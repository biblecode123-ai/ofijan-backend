<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CSModelExamOSSECompilerAOCSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Model Exam OS, SE, Compiler, AOC & Automata...');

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
            ['exam_title' => 'Model Exam OS, SE, Compiler, AOC & Automata'],
            [
                'description' => 'Model Examination covering Operating Systems, Software Engineering, Compiler Design, Architecture & Organization of Computers (AOC), and Automata & Computability Theory with 110 questions and explanations.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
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

        // 6. Questions definition (110 Questions)
        $questions = [
            [
                'part' => 'Compiler Design',
                'text' => 'Which one of the following is considered as a sequence of characters in a token.',
                'options' => ['Taxeme', 'Pattern', 'Lexeme', 'Token'],
                'answer' => 2,
                'explanation' => 'A lexeme is a sequence of characters in a source program that matches the pattern for a token.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'An Operating system: Enables the programmer to draw a flow chart, provides a layer user-friendly interface, Links a program with subroutine it references',
                'options' => ['All of the above', 'None of the above'],
                'answer' => 0,
                'explanation' => 'All are functions and utilities provided directly or via layered tools of an operating system environment.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Requirements which arise from factors which are external to the system and its development process is called?',
                'options' => ['Product requirement', 'External requirement', 'Organization requirement', 'Verifiable requirement'],
                'answer' => 1,
                'explanation' => 'External requirements arise from factors that are external to the system and its development process (e.g., regulatory, legislative, ethical).',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The unit of a computer system which executes program, communicates with and often controls the operation of other subsystems is the ______?',
                'options' => ['CPU', 'Control unit', 'Both a and b', 'Peripheral unit'],
                'answer' => 2,
                'explanation' => 'The Central Processing Unit (CPU), comprising the Control Unit (CU) and ALU, executes instructions and controls subsystem operations.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'The set of all strings over Σ = {a,b} in which all strings having bbbb as substring is',
                'options' => ['(a+b)* bbbb (a+b)*', '(a+b)* bbb (a+b)*', '(a+b)* bbbb (a+b)*', '(a+b)* bbb (a+b)'],
                'answer' => 0,
                'explanation' => '(a+b)* bbbb (a+b)* represents the regular expression matching any string containing "bbbb" as a contiguous substring.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'An Operating system is a collection of',
                'options' => ['Software routines', 'Input-output devices', 'Hardware components', 'All of these'],
                'answer' => 0,
                'explanation' => 'An operating system is fundamentally a collection of software routines/system programs that manage computer hardware and resources.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ represents a set of actions performed by a system for a specific goal.',
                'options' => ['Component', 'Use case', 'Class', 'Object'],
                'answer' => 1,
                'explanation' => 'A use case represents a sequence of actions performed by a system that yields an observable result of value for an actor.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'An operating system that reads and reacts in terms of actual time is called',
                'options' => ['Real time system', 'Parallel system', 'Batch system', 'Time sharing system'],
                'answer' => 0,
                'explanation' => 'A real-time operating system (RTOS) guarantees processing and response to inputs within strict, actual time constraints.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'In a compiler, the data structure responsible for the management of information about variables and their attributes is called',
                'options' => ['Semantic stack', 'Parser table', 'Abstract syntax tree', 'Symbol table'],
                'answer' => 3,
                'explanation' => 'The symbol table stores information about identifiers such as type, scope, memory location, and attributes.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The process of entering data into a ROM is called',
                'options' => ['burning in the ROM', 'changing the ROM', 'charging the ROM', 'programming the ROM'],
                'answer' => 3,
                'explanation' => 'Writing data or firmware into Read-Only Memory is known as programming (or flashing/burning) the ROM.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Set of all processes residing in main memory, ready and waiting to execute is called',
                'options' => ['Ready Queue', 'Job queue', 'Devices Queue', 'CPU Queue'],
                'answer' => 0,
                'explanation' => 'The Ready Queue contains the list of all processes residing in main memory that are ready and waiting to execute on the CPU.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'A common group of wires that interconnect components in a computer system.',
                'options' => ['Bus', 'Flag', 'I/O read control', 'Registers'],
                'answer' => 0,
                'explanation' => 'A system bus is a communication pathway consisting of a collection of wires connecting CPU, memory, and I/O devices.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Which one of the following is not front-end phase of compiler?',
                'options' => ['Code generation', 'Syntax analysis', 'Lexical analysis', 'Semantic analysis'],
                'answer' => 0,
                'explanation' => 'Code generation and machine-dependent optimization belong to the back-end of a compiler.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The average time required to reach a storage location in auxiliary memory such as magnetic disks and get its contents is called',
                'options' => ['Seek Time', 'Transfer Time', 'Access Time', 'Latency'],
                'answer' => 0,
                'explanation' => 'Seek time is the time required for the disk read/write head to position itself over the desired cylinder/track.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Card reader is an example of',
                'options' => ['Multi-tasking', 'Multiprogramming', 'Batch operating system', 'None of these'],
                'answer' => 2,
                'explanation' => 'Punched card readers were standard input devices used in early batch processing operating systems.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'TM is more powerful than FSM because',
                'options' => [
                    'it has no finite state control',
                    'the tape movement is confined to one direction',
                    'it has the capability to remember',
                    'it has no capability to remember arbitrary long sequences of input symbols',
                ],
                'answer' => 2,
                'explanation' => 'Turing Machines possess an infinite, read/write tape memory, giving them the capability to remember arbitrarily long sequences.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'Which interrupt establishes a priority over the various sources to determine which request should be entertained first?',
                'options' => ['Polling', 'Daisy chaining', 'Priority interrupt', 'All of above'],
                'answer' => 2,
                'explanation' => 'A priority interrupt system establishes an ordering of precedence among various interrupt sources.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Which of the following statements is (are) correct?',
                'options' => [
                    'Recursive languages are closed under complementation',
                    'If a language and its complement are both regular, the language is recursive',
                    'Set of recursively enumerable language is closed under union',
                    'All of these',
                ],
                'answer' => 3,
                'explanation' => 'All stated closure properties are valid in formal language and computability theory.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'In non-deterministic PDA, there are more than one outgoing edges from which of the following states?',
                'options' => ['READ or POP', 'START or READ', 'POP or REJECT', 'PUSH or POP'],
                'answer' => 0,
                'explanation' => 'Non-determinism in PDAs allows multiple transitions on reading an input symbol (READ) or popping from the stack (POP).',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Pumping lemma is generally used for proving',
                'options' => [
                    'a given grammar is regular',
                    'a given language is not regular',
                    'whether two given regular expressions are equivalent',
                    'none of the above',
                ],
                'answer' => 1,
                'explanation' => 'The Pumping Lemma for regular languages is a proof technique used by contradiction to prove that a language is not regular.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'In Process Control Block, Program Counter holds information about',
                'options' => [
                    'Memory allocated to the process',
                    'Contents of all process-centric registers',
                    'Current executing program',
                    'None',
                ],
                'answer' => 2,
                'explanation' => 'The Program Counter (PC) contains the address of the next instruction to be executed for the process.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'The correct form of regular expression for identifier is',
                'options' => [
                    'Letter(letter+digit)*',
                    'Letter(operator+digit)*',
                    'Operator(letter+digit)*',
                    'Digit(letter+digit)*',
                ],
                'answer' => 0,
                'explanation' => 'Identifiers in most programming languages begin with a letter followed by zero or more letters or digits: Letter(letter+digit)*.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'The aspects of User Interface Design Usability can be divided into separate aspects, what are they?',
                'options' => [
                    'Cohesion, coupling and design',
                    'Efficiency, learnability, error handling, acceptability',
                    'Deployment, user interface',
                    'Pattern, architecture',
                ],
                'answer' => 1,
                'explanation' => 'Key usability attributes include learnability, efficiency, memorability, error handling/recovery, and user satisfaction/acceptability.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following diagrams used to describe the behavior of a system that Focus on flow of activity of internal process in object?',
                'options' => ['Activity Diagram', 'State diagram', 'Sequence diagram', 'Collaboration diagram'],
                'answer' => 0,
                'explanation' => 'UML Activity Diagrams model procedural flow and business workflows between participating objects.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'One of the following types of design that concerned with understanding how a system should be organized and designing the overall structure of that system',
                'options' => ['Product design', 'Architectural design', 'Software design', 'Implementation'],
                'answer' => 1,
                'explanation' => 'Architectural design identifies major system components, subsystems, and the communications between them.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'In a context-sensitive grammar, number of grammar symbols on the left hand side of a production cannot be greater than the number of',
                'options' => [
                    'Grammar symbols on the right hand side',
                    'Terminals on the right hand side',
                    'Non-terminals on the right hand side',
                    'All of these',
                ],
                'answer' => 0,
                'explanation' => 'For CSG productions α → β, the non-contracting condition requires |α| ≤ |β| (length of LHS ≤ length of RHS).',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'Which among following can be considered as most advanced ROM?',
                'options' => ['DRAM', 'EEPROM', 'RAM', 'PROM'],
                'answer' => 1,
                'explanation' => 'EEPROM (Electrically Erasable Programmable Read-Only Memory) allows byte-level electrical erasing and reprogramming in-circuit.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'If we want to describe the complement of a language, then it is very important to describe the ______ of that language over which the language is defined.',
                'options' => ['Alphabet', 'Grammar', 'State space', 'Production rules'],
                'answer' => 0,
                'explanation' => 'The complement of L is Σ* - L, which requires defining the underlying alphabet Σ.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Which of the following statement/s is/are correct regarding Rice\'s theorem for Turing machines?',
                'options' => [
                    'Any non-trivial semantic property of the language recognized by a Turing machine is undecidable',
                    'L1 and L2 language equivalence is undecidable',
                    'Emptiness testing for Turing machines is undecidable',
                    'All of these',
                ],
                'answer' => 3,
                'explanation' => 'Rice\'s Theorem proves that all non-trivial language properties of recursively enumerable languages are undecidable.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The First 16-bit Microprocessor was ______',
                'options' => ['Intel 8086', '8080', '8085', 'None'],
                'answer' => 0,
                'explanation' => 'The Intel 8086, released in 1978, was the first commercial 16-bit microprocessor.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The ______ memory is employed in computer systems to compensate for the speed differential between main memory access time and processor logic.',
                'options' => ['Associative', 'Virtual', 'Cache', 'Auxiliary'],
                'answer' => 2,
                'explanation' => 'Cache memory is a small, ultra-fast memory placed between CPU registers and main RAM to bridge the speed gap.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'How many phases are there in compiler?',
                'options' => ['2', '6', '4', '5'],
                'answer' => 1,
                'explanation' => 'A classic compiler consists of 6 phases: Lexical Analysis, Syntax Analysis, Semantic Analysis, Intermediate Code Generation, Code Optimization, and Code Generation.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'FSM can recognize',
                'options' => ['Any grammar', 'Only CFG', 'Both (a) and (b)', 'Only regular grammar'],
                'answer' => 3,
                'explanation' => 'Finite State Machines (FSMs) recognize Type-3 (Regular) grammars and languages.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which of the following Is not a part of the operating system?',
                'options' => ['Input/output control program', 'Job control program', 'Supervisor', 'Performance monitor'],
                'answer' => 3,
                'explanation' => 'A performance monitor is an external administrative utility/application software, not part of the OS core kernel.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'Memory Unity accessed by content is called',
                'options' => ['Read only Memory', 'Programmable Memory', 'Virtual Memory', 'Associative Memory'],
                'answer' => 3,
                'explanation' => 'Associative Memory (or Content Addressable Memory - CAM) accesses data words by matching their content rather than by memory address.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Consider a language L for which there exists a Turing machine TM, T, that accepts every word in L and either rejects or loops for every word not in L. The language L is',
                'options' => ['NP hard', 'NP complete', 'Recursive', 'Recursively enumerable'],
                'answer' => 3,
                'explanation' => 'A language recognized (semi-decided) by a Turing machine that halts on accepted words and may loop infinitely on invalid words is Recursively Enumerable.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following requirement that state the detailed description of what the system should do?',
                'options' => ['User-requirement', 'System requirement', 'Documentation', 'Business process'],
                'answer' => 1,
                'explanation' => 'System requirements set out detailed descriptions of the system functions, services, and operational constraints.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => '______ contains programs that allow DOS to use keyboard, video display, printer, and other I/O devices.',
                'options' => ['IO.SYS', 'Input', 'MOUSE', 'SYS'],
                'answer' => 0,
                'explanation' => 'IO.SYS contains device drivers and initialization routines in MS-DOS for standard peripherals.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'One of the following alternatives is not operating system',
                'options' => ['UNIX', 'MS-DOS', 'CP/M', 'PASCAL'],
                'answer' => 3,
                'explanation' => 'PASCAL is a high-level programming language, not an operating system.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Compiler is a program that',
                'options' => [
                    'Accepts a program written in a high-level language and produces an object program',
                    'Appears to execute a source program as if it were machine language',
                    'Automates the translation of assembly language into machine language',
                    'Translates program from machine language to high level language',
                ],
                'answer' => 0,
                'explanation' => 'A compiler translates source code written in a high-level programming language into target machine/object code.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following modeling language in the field of software engineering that is intended to provide a standard way to visualize the design of a system?',
                'options' => ['UML diagram', 'Gantt Chart', 'Pie chart', 'System development life cycle'],
                'answer' => 0,
                'explanation' => 'Unified Modeling Language (UML) is the industry standard visual modeling language for software architecture and design.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'Why we need to have secondary storage?',
                'options' => [
                    'Store large volume of data that exceed the capacity of main memory',
                    'Perform arithmetic and logical operations',
                    'Both',
                    'None',
                ],
                'answer' => 0,
                'explanation' => 'Secondary storage provides non-volatile, large-capacity persistence for data and programs exceeding physical RAM limits.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'The systems with more than one CPU in close communication with the others is called',
                'options' => ['Communication', 'Multiprocessor', 'Controller', 'Processor'],
                'answer' => 1,
                'explanation' => 'Multiprocessor (parallel) systems feature two or more processors sharing memory, bus, and peripherals.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following defines functions of a software system and functionality that define "what a system is supposed to accomplish?"',
                'options' => ['Functional requirement', 'Feasibility', 'Non-functional requirement', 'Economic feasibility'],
                'answer' => 0,
                'explanation' => 'Functional requirements describe system capabilities, services, and behaviors.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'From the given alternatives one is different from other?',
                'options' => ['CreateProcess()', 'ExitProcess()', 'WaitForSingleObject()', 'Fork()'],
                'answer' => 3,
                'explanation' => 'Fork() is a POSIX/UNIX system call, while CreateProcess(), ExitProcess(), and WaitForSingleObject() are Windows Win32 APIs.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'In a compiler, keywords of a language are recognized during?',
                'options' => ['Parsing', 'Lexical analysis', 'Semantic analysis', 'Syntax analysis'],
                'answer' => 1,
                'explanation' => 'Keywords and identifiers are scanned and converted into token streams during the lexical analysis phase.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which one of the following Application Program Interface (API) is corresponding to UNIX operating system?',
                'options' => ['POSIX API', 'Win 32 API', 'Java API', 'JVM'],
                'answer' => 0,
                'explanation' => 'POSIX (Portable Operating System Interface) is the standard API family for UNIX and Unix-like operating systems.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Positions in a transition diagram are called ______ for recognition of tokens.',
                'options' => ['States', 'Transition', 'Mapping Function', 'Input tape'],
                'answer' => 0,
                'explanation' => 'In finite automata and transition diagrams, positions/nodes represent states.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ is the process of translating the detailed design into code.',
                'options' => ['Testing', 'Interface', 'Implementation', 'Design'],
                'answer' => 2,
                'explanation' => 'Implementation (or coding) translates software design models and algorithms into source code.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The performance of the cache memory is measured in terms of?',
                'options' => ['Miss Ratio', 'Chat Ratio', 'Copy Ratio', 'Hit Ratio'],
                'answer' => 3,
                'explanation' => 'Cache efficiency is primary quantified by the Hit Ratio (percentage of memory accesses found in cache).',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ is the science and art of building significant software systems that are on time and budget.',
                'options' => ['Software process', 'Software engineering', 'Requirement analysis', 'Software design'],
                'answer' => 1,
                'explanation' => 'Software engineering is the systematic engineering approach to developing software systems within budget and schedule constraints.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'One of the following alternatives is not correct reason for process creation',
                'options' => [
                    'Parent and children share all resources',
                    'Children share subset of parent\'s resources',
                    'Child has exceeded allocated resources',
                    'Parent and child share no resource',
                ],
                'answer' => 2,
                'explanation' => 'A process exceeding its allocated resources causes process termination, not process creation.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'Which one of the following statements is not the function of I/O interface?',
                'options' => [
                    'Control and timing',
                    'Processor communication',
                    'Device communication',
                    'None of the above',
                ],
                'answer' => 3,
                'explanation' => 'Control & timing, CPU communication, and peripheral device communication are all standard functions of an I/O interface.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ is the process of finding differences between the expected behavior specified by system models and the observed behavior of the system.',
                'options' => ['Testing', 'Designing', 'Implementation', 'planning'],
                'answer' => 0,
                'explanation' => 'Testing evaluates system execution to discover bugs and ensure observed outputs match expected specifications.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Which of the followings states are called the halt states?',
                'options' => ['ACCEPT AND START', 'ACCEPT and READ', 'ACCEPT and REJECT', 'ACCEPT AND WRITE'],
                'answer' => 2,
                'explanation' => 'In Turing machine formal models, ACCEPT and REJECT are halting states.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'What is the primary motivation for using Boolean algebra to simplify logic expressions?',
                'options' => [
                    'It may make it easier to understand the overall function of the circuit.',
                    'It May reduce the number of gates.',
                    'It May reduce the number of inputs required.',
                    'All of the above',
                ],
                'answer' => 3,
                'explanation' => 'Minimizing Boolean logic reduces gate count, propagation delay, input pin requirements, and circuit complexity.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following engineering process model that Set out the requirements and constraints on the system?',
                'options' => ['Design', 'Manufacturing', 'Specification', 'Test'],
                'answer' => 2,
                'explanation' => 'Software specification formally defines requirements, behavior, and system constraints.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Why coding standards are needed?',
                'options' => [
                    'For copy the file from one standard to other',
                    'Greater consistency between developers',
                    'For user to understand easily',
                    'For developing system',
                ],
                'answer' => 1,
                'explanation' => 'Coding conventions ensure consistency, readability, maintainability, and quality across development teams.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'From the given alternatives the incorrect statement about process creation is/are',
                'options' => [
                    'Parent and children share all resources',
                    'Children share subset of parent resources',
                    'Parent share sub of child resource',
                    'All of the above',
                ],
                'answer' => 2,
                'explanation' => 'A parent process cannot inherit or share subsets of resources created solely by its child after creation.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which of the following software is used to simplify using of system software?',
                'options' => ['Operating system', 'Application software', 'Utility software', 'Device driver'],
                'answer' => 2,
                'explanation' => 'Utility software helps analyze, configure, optimize, or maintain a computer, simplifying tasks for users and system software.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'The multi-user Operating System is based on the concept of',
                'options' => ['Time-losing', 'Time-sharing', 'Time-pooling', 'Time-gaining'],
                'answer' => 1,
                'explanation' => 'Multi-user operating systems use CPU time-sharing to allow multiple users to interact simultaneously.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'One of the purposes of using interaction diagram is?',
                'options' => [
                    'To identify the requirement',
                    'To describe the structural organization of the objects',
                    'To identify the relationship',
                    'To design the use case diagram',
                ],
                'answer' => 1,
                'explanation' => 'Interaction diagrams model how objects collaborate and interact message-by-message within dynamic structures.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Lexical analysis is modeled on the basis of:',
                'options' => ['Finite Automata', 'Context free grammar', 'Regular expression', 'A and C'],
                'answer' => 3,
                'explanation' => 'Lexical specifications use Regular Expressions and are implemented via Finite Automata (DFA/NFA).',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ is an investigation to check that a development is worthwhile or not.',
                'options' => ['Feasibility study', 'Requirement elicitation', 'Requirement specification', 'Requirement validation'],
                'answer' => 0,
                'explanation' => 'A feasibility study determines whether a proposed project is technically, financially, and operationally viable.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'The tokens generated by lexical analyzer are accepted by the next phase of compiler',
                'options' => ['Semantic Analyzer', 'Syntax Analyzer', 'Lexical Analyzer', 'Code Optimizer'],
                'answer' => 1,
                'explanation' => 'The syntax analyzer (parser) takes the stream of tokens produced by the lexical analyzer.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Regular Expression for the language of words containing even number of a\'s is?',
                'options' => ['(a+b)aba(a+b)', 'a+bbaabaa', '(a+b)ab(a+b)', '(b*ab*ab*)*'],
                'answer' => 3,
                'explanation' => '(b*ab*ab*)* (or (b + ab*a)*) generates all strings over {a,b} with an even number of a\'s.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'One of the following is not function of Lexical analyzer?',
                'options' => ['It produces stream of tokens', 'It eliminates blank and comments', 'It parses the syntax', 'It reports errors'],
                'answer' => 2,
                'explanation' => 'Parsing syntax and building parse trees is the responsibility of the syntax analyzer.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'The process of compilation starts with the first phase called',
                'options' => ['Semantic Analysis', 'Syntax analysis', 'Lexical Analysis', 'Code Generation'],
                'answer' => 2,
                'explanation' => 'The compiler\'s linear analysis starts with Lexical Analysis (scanning).',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'If S = {x}, then S* will be.',
                'options' => [
                    '{∧, XX, XXXX, XXXXXX, XXXXXXX, ...}',
                    '{∧, X, XXX, XXXX, XXXXX, ...}',
                    '{∧, X, XX, XXX, XXXX, ...}',
                    '{∧, X, XXX, XXXX, XXXXXXX, ...}',
                ],
                'answer' => 2,
                'explanation' => 'Kleene star S* for {x} generates {ε (∧), x, xx, xxx, xxxx, ...}.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following types of testing by dividing the smallest component of the software system into a module?',
                'options' => ['Integration testing', 'Unit testing', 'System testing', 'Validation testing'],
                'answer' => 1,
                'explanation' => 'Unit testing tests individual units, modules, or functions in isolation.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => '______ is scanner generator tool.',
                'options' => ['Lex', 'YACC', 'Automatic Code Generator', 'Data Flow Engines'],
                'answer' => 0,
                'explanation' => 'Lex (and Flex) is the classic lexical analyzer / scanner generator tool.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'The intersection of CFL and regular language',
                'options' => ['Is always regular', 'always context free', 'Both (a) and (b)', 'Need not be regular'],
                'answer' => 1,
                'explanation' => 'The intersection of a Context-Free Language (CFL) and a Regular language is always a CFL.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Any person or organization that is affected by the system in some way and so who has a legitimate interest is called?',
                'options' => ['Stakeholders', 'Use cases', 'UML', 'Design'],
                'answer' => 0,
                'explanation' => 'Stakeholders are individuals, groups, or entities affected by or with an interest in the system.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ denotes a semantic (meaning) connection between two classes.',
                'options' => ['Association', 'Structure', 'Meaning', 'Objects'],
                'answer' => 0,
                'explanation' => 'In UML class diagrams, an Association represents a structural or semantic relationship between classes.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'For the loop: P=0; for(i=0; p<=n; i++) { p=p+i; statements; } The time complexity is:',
                'options' => ['O(n)', 'O(√n)', 'O(n log n)', 'O(n²)'],
                'answer' => 1,
                'explanation' => 'p grows as the sum 1 + 2 + ... + k ≈ k²/2. When k²/2 ≈ n, k ≈ √(2n), giving time complexity O(√n).',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following types of UML Diagram which describes the flow of control from one state to another state?',
                'options' => ['State chart diagram', 'Collaboration diagram', 'Component diagram', 'Activity diagram'],
                'answer' => 0,
                'explanation' => 'Statechart (State Machine) diagrams describe object lifecycles, states, and transition triggers.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following architectural pattern of design which Separates presentation and interaction from the system data?',
                'options' => ['Model-view-controller', 'Layered architecture', 'Repository architecture', 'Server-client architecture'],
                'answer' => 0,
                'explanation' => 'MVC (Model-View-Controller) decouples data modeling (Model), user interface (View), and input logic (Controller).',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'In message passing method of the given alternatives the sender sends the message and continue execution without blocking:',
                'options' => ['Non-blocking send (Asynchronous)', 'Blocking send (Synchronous)', 'Rendezvous', 'Deferred send'],
                'answer' => 0,
                'explanation' => 'Non-blocking (asynchronous) send allows the sending process to resume execution immediately.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'The language that can be expressed by any regular expression is called a ______',
                'options' => ['Regular language', 'Recursive language', 'Recursively enumerable language', 'CFL'],
                'answer' => 0,
                'explanation' => 'Languages generated by regular expressions and recognized by finite automata are Regular Languages.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'The part of an PDA, where the input string is placed before it is run, is called?',
                'options' => ['State', 'Transition', 'Input Tape', 'Output Tape'],
                'answer' => 2,
                'explanation' => 'The input sequence in an automaton is read sequentially from the Input Tape.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'The false statements about UNIX operating system is/are',
                'options' => ['Multi-user', 'Single-User', 'Can run on PC and other system', 'Multi-tasking'],
                'answer' => 1,
                'explanation' => 'UNIX is a multi-user, multi-tasking operating system; claiming it is single-user is false.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Which one of the following is not accepted by the regular expression (0+1)*(00+11)(0+1)*1010101000110001010001110011?',
                'options' => ['01010101000110001010001110011', '0010101000110001010001110011', '1110101000110001010001110011', 'None of the above'],
                'answer' => 3,
                'explanation' => 'Strings containing either 00 or 11 in their prefix are accepted by the pattern.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Information to include in a formal test case?',
                'options' => [
                    'Identification, classification, Instructions, expected result',
                    'Test case design',
                    'Test case documentation',
                    'Final report of design',
                ],
                'answer' => 0,
                'explanation' => 'Standard test cases require Test ID, test condition/classification, input instructions/preconditions, and expected results.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'The False statements about characteristics of Direct communication is/are',
                'options' => [
                    'Links are established automatically',
                    'link is associated with more than one pair of communicating processes',
                    'Between each pair there exists exactly one link',
                    'The link may be unidirectional, but is usually bi-directional',
                ],
                'answer' => 1,
                'explanation' => 'In direct communication, each communication link is associated with exactly one pair of communicating processes.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which of the following software products which are commissioned by a specific customer and developed specially by some contractor?',
                'options' => ['Generic products', 'Customized products', 'Both', 'None'],
                'answer' => 1,
                'explanation' => 'Customized (bespoke) software products are developed specifically for a single client.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Grammar of the programming is checked at ______ phase of compiler.',
                'options' => ['Semantic analysis', 'Syntax analysis', 'Lexical Analysis', 'Code generation'],
                'answer' => 1,
                'explanation' => 'Grammar rules and syntax correctness are verified during Syntax Analysis (Parsing).',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The DMA transfers are performed by a control circuit called as',
                'options' => ['Device interface', 'DMA controller', 'Data controller', 'Overlooker'],
                'answer' => 1,
                'explanation' => 'Direct Memory Access is managed and coordinated by a dedicated DMA Controller (DMAC).',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ is a transformation of the analysis model into a system design (solution domain) model.',
                'options' => ['Documentation', 'Implementation', 'Forms', 'Software design'],
                'answer' => 3,
                'explanation' => 'Software design maps problem domain analysis specifications into solution domain models.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'In the process of compilation, compilation of program is done in how many parts?',
                'options' => ['8', '6', '2', '4'],
                'answer' => 1,
                'explanation' => 'The compilation process is structured into 6 sequential phases.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'The scheduling queue that contains set of all processes in the system is',
                'options' => ['Device queues', 'Job queues', 'Ready queue', 'There are no queues contain set of process'],
                'answer' => 1,
                'explanation' => 'The Job Queue contains all processes admitted into the system.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Problems arise when functional requirements are not precisely stated is called?',
                'options' => ['Requirement analysis', 'Design analysis', 'Requirements imprecision', 'Stakeholders'],
                'answer' => 2,
                'explanation' => 'Requirements imprecision occurs when ambiguity leads to differing interpretations by developers and users.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'If the registers in the interface share a common clock with the CPU registers, the Transfer between the two units is said to be ______.',
                'options' => ['Synchronous', 'Serial', 'Parallel', 'Asynchronous'],
                'answer' => 0,
                'explanation' => 'Data transfers driven by a shared, synchronized master clock are synchronous transfers.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'The language of all strings defined over alphabet set = {x, y} that ends with different letters will have the maximum length of:',
                'options' => ['infinite', '1', '2', '3'],
                'answer' => 0,
                'explanation' => 'Strings matching the rule can be arbitrarily long (e.g. x...xy or y...yx), so the maximum length is infinite.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'When you test software, you execute a program using',
                'options' => ['Real-time data', 'artificial data', 'machinery', 'software'],
                'answer' => 1,
                'explanation' => 'Software testing uses artificial test datasets designed to exercise specific program pathways.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => '______ is used to describe the class or category of the input string.',
                'options' => ['Lexeme', 'Token', 'Pattern', 'Language'],
                'answer' => 2,
                'explanation' => 'A pattern describes the rule or form that lexemes of a token category must follow.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Which one of the following is not a phase of compiler?',
                'options' => ['Syntax', 'Semantic', 'Lexical', 'Testing'],
                'answer' => 3,
                'explanation' => 'Testing is a software development lifecycle phase, not a compiler translation phase.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'One of the following is not features of compilers',
                'options' => ['Correctness', 'Slow compilation', 'Speed of compilation', 'good error reporting'],
                'answer' => 1,
                'explanation' => 'Slow compilation is an undesirable property; fast compilation speed is preferred.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Why to use decomposition in system design?',
                'options' => [
                    'For identifying subsystems',
                    'For measuring dependencies between two subsystems',
                    'For measuring the dependence among classes',
                    'For deploying diagram',
                ],
                'answer' => 0,
                'explanation' => 'Functional and architectural decomposition breaks complex systems into manageable subsystems and modules.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'The technique of synchronizing the CPU with peripheral device in which the device sends a signal when it is ready?',
                'options' => ['Direct Memory Access', 'Interrupt-initiated I/O', 'Polling', 'Handshaking'],
                'answer' => 1,
                'explanation' => 'In interrupt-initiated I/O, the interface issues an interrupt request when data is ready for transfer.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which of the following is not correct about user point of view related to Operating system',
                'options' => [
                    'User communication with computer via input and output devices',
                    'User view computer according to interface being used',
                    'User see computer as the program most intimately involved with the hardware.',
                    'Operating system used as tool to maximize resource utilization',
                ],
                'answer' => 2,
                'explanation' => 'Viewing the OS as the low-level program intimately controlling hardware is the system view, not the user view.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => '______ is a method of simultaneously breaking up and running program tasks on multiple microprocessors.',
                'options' => ['Asymmetric', 'Parallel processing', 'Symmetric Processing', 'None'],
                'answer' => 1,
                'explanation' => 'Parallel processing divides computational tasks across multiple processors concurrently.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'Which one of the following is Not prominent features of any microprocessor',
                'options' => ['Cost-effective', 'Large in Size', 'Low Power Consumption', 'Versatility'],
                'answer' => 1,
                'explanation' => 'Microprocessors are compact Integrated Circuits (ICs), not large in physical size.',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'A Turing machine is a',
                'options' => ['Real machine', 'Abstract machine', 'Hypothetical machine', 'More than one option is correct'],
                'answer' => 3,
                'explanation' => 'A Turing machine is both a hypothetical mathematical model and an abstract theoretical machine.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'The final task in the requirements engineering process is?',
                'options' => [
                    'System requirement specification',
                    'Requirement planning',
                    'System design and documentation',
                    'System implementation',
                ],
                'answer' => 0,
                'explanation' => 'The output and final formal artifact of the requirements engineering process is the Software Requirements Specification (SRS).',
            ],
            [
                'part' => 'Automata & Theory of Computation',
                'text' => 'Basic limitation of FSM is that it',
                'options' => [
                    'Cannot remember arbitrary large amount of information',
                    'Sometimes fails to recognize grammars that are Regular',
                    'Sometimes recognizes grammars are not Regular',
                    'None of these',
                ],
                'answer' => 0,
                'explanation' => 'FSMs have strictly finite state memory and cannot count or store arbitrarily large inputs.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which one of the following building blocks of UML things that define the static part of the model and represent the physical and conceptual elements?',
                'options' => ['Structural', 'Behavioral', 'Both', 'None'],
                'answer' => 0,
                'explanation' => 'Structural things (classes, interfaces, nodes, components) represent static physical/conceptual elements in UML.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => '______ is a process of obtaining the requirements of a system from users, customers and other stakeholders.',
                'options' => ['Requirement elicitation', 'Requirement gathering', 'Requirement checking', 'Requirement validation'],
                'answer' => 0,
                'explanation' => 'Requirement elicitation is the practice of discovering requirements through stakeholder interviews, workshops, and observation.',
            ],
            [
                'part' => 'Compiler Design',
                'text' => 'Which one of the following is optional phase of compiler?',
                'options' => ['Syntax analysis', 'intermediate code generator', 'code optimization', 'lexical analysis'],
                'answer' => 2,
                'explanation' => 'Code optimization can be skipped without affecting the semantic validity of target machine code.',
            ],
            [
                'part' => 'Computer Architecture (AOC)',
                'text' => 'A method of asynchronous data transfer that employs two control lines to ensure successful data transfer?',
                'options' => ['Handshaking', 'Serial data transfer', 'Strobe control', 'A & B'],
                'answer' => 0,
                'explanation' => 'Handshaking uses two handshake lines (e.g. Request and Acknowledge) to synchronize asynchronous transfers.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'The scheduler between new created process and Ready Queue is',
                'options' => ['Short term scheduler', 'Medium term scheduler', 'Long term scheduler', 'No scheduler'],
                'answer' => 2,
                'explanation' => 'The Long-Term Scheduler (Job Scheduler) selects newly created processes from secondary storage into the Ready Queue in RAM.',
            ],
        ];

        $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Model Exam OS, SE, Compiler, AOC & Automata (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}
