<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class ComputerScienceExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10006;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Computer Science Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 10,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Consider nav ul { list-style-type: none; margin: 0; padding: 0; } What problem does this solve when creating a navigation bar?', 'answer' => 'Removes bullet points and default spacing, allowing custom layout', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Removes bullet points and default spacing, allowing custom layout', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Aligns the navbar to the right of the page', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Adds hover effects to list items', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Converts the list into a dropdown menu', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which AI approach most directly supports understanding biological intelligence behavior as a scientific goal?', 'answer' => 'Cognitive AI', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Weak AI', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Applied AI', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cognitive AI', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Strong AI', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In client-server database architecture, what is the primary role of the server?', 'answer' => 'Store and manage shared data, enforce ACID properties, and process client requests', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide the GUI for end users', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Initiate all network connections and poll clients for updates', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Store and manage shared data, enforce ACID properties, and process client requests', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Cache all user sessions locally for offline access', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which automaton is powerful enough to recognize the language L = {aⁿbⁿcⁿ | n ≥ 1}?', 'answer' => 'Linear Bounded Automaton (LBA)', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'DFA', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Linear Bounded Automaton (LBA)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'NFA', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Pushdown Automaton (PDA)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In two-phase locking (2PL), during which phase may a transaction acquire locks but not release any?', 'answer' => 'Growing phase', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Growing phase', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Commit phase', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Validation phase', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shrinking phase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To extend the connectivity of processor bus we use:', 'answer' => 'Multi bus', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'SCSI', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'PCI', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Controllers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Multi bus', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Combinational circuit differ from sequential circuit primarily because', 'answer' => 'The output of combinational circuit depends only on the present input, not on past output.', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Combinational circuit cannot be built using logic circuit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The output of combinational circuit depends only on the present input, not on past output.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Sequential circuit have no feedback while combinational circuit do', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The combinational circuit requires clock signal, but sequential circuit do not', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is Greedy Best-First Search not guaranteed to be optimal or complete?', 'answer' => 'It ignores path cost g( n) and relies only on h( n)', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'It ignores path cost g( n) and relies only on h( n)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It always chooses the shallowest node', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It expands nodes in FIFO order', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It requires full knowledge of the goal state in advance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the following statement which is correct about this pointer in c++?', 'answer' => 'This pointer passed as hidden argument in all non-static variables of the class.', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'This pointer passed as hidden argument in all non-static variables of the class.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'This pointer passed as hidden argument in all static variables of the class.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'This pointer passed as hidden argument in all static function of the class.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'This pointer passed as hidden argument in all function of the class.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In class diagram, if class Car has solid diamond points to class Engine, what does this indicates?', 'answer' => 'Engine is the part of Car and cannot exist without it', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Car uses Engine temporarily', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Engine can exist independently of the Car', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Engine is the part of Car and cannot exist without it', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Car inherits from Engine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The amount of time the algorithm takes on the smallest possible set of inputs is called_____', 'answer' => 'Best time', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Average time', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Small time', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Worst time', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Best time', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'For a weak entity set to be meaningful, it must be associated with another entity set, called the', 'answer' => 'Strong entity set', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Identifying set', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Strong entity set', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Neighbor set', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Owner set', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the application level service?', 'answer' => 'Installing a new service', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Proxies and agents', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Installing a new service', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'E-mail configuration', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Quality of service', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A language that allows the DBA or user to describe and name the entities, attributes, and relationships required for the application is__________', 'answer' => 'Data Definition Language (DDL)', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Transaction control language (TCL)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data control language (DCL)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data Manipulation Language (DML)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data Definition Language (DDL)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is linear data structure?', 'answer' => 'Array', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Tree', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Array', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Queue', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Linked list', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main purpose of syntax-directed translation in a compiler?', 'answer' => 'To interleave semantic analysis with syntax analysis using attributes attached to grammar symbols', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'To interleave semantic analysis with syntax analysis using attributes attached to grammar symbols', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To generate optimized machine code directly', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To tokenize the source code', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To replace the parser with a finite automaton', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What will be the output of the following program segment? public class Calculation { public static void main(String[] args) { int sum = 0; for(int j = 1; j', 'answer' => '55', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => '55', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '44', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '33', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '66', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which keyword is used in Java to create a subclass that inherits from a superclass?', 'answer' => 'Extends', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Inherits', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Superclass', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Extends', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Implements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the output of the following C++ code fragment? Int a=6, b=8; Int x=2, y=4; Int c(x>y? (a Cout', 'answer' => 'a=6 b=7 c=4', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'a=6 b=5 c=4', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a=6 b=7 c=5', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'a=8 b=6 c=5', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'a=6 b=7 c=4', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '___________is a collection of related fields that can be treated as a unit by some application program.', 'answer' => 'Record', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Rows', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Field', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Record', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Database', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Straight directed translation uses:', 'answer' => 'Grammar with sematic rule', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Purely lexical rules', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Backtracking algorithms', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Grammar without attributes', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Grammar with sematic rule', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the first operation or step in CPU instruction cycle?', 'answer' => 'Fetching the instruction', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Executing the instruction', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Handling interrupt', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decoding the instruction', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fetching the instruction', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which search strategy tries to expand the node that is closest to the goal, on the grounds that this is likely to lead to a solution quickly; Thus, it evaluates nodes by using just the heuristic function: f ( n) = h ( n).', 'answer' => 'Greedy best-first search', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Uniform-cost search', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Greedy best-first search', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Depth-first search', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A* search', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a top-down parser without backtracking?', 'answer' => 'Predictive parser', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'LR parser', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Brute force parser', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Operator precedence parser', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Predictive parser', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'How many layers are there in OSI reference model?', 'answer' => '7', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => '7', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '6', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '5', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '4', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a computer structural component that provides for communication among CPU, main memory and I/O?', 'answer' => 'System interconnection', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'System unit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Computer network', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'CPU', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System interconnection', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Assume that we are able to specify that Mr. Getahun can view the database record, but cannot change the value of the record. Which security management technique was used in this scenario?', 'answer' => 'Access Control', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Access Control', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Availability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Non-repudiation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Integrity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Suppose, a developer proposes using deferred update with no checkpoints in a hightransaction OLTP system. What is the most serious drawback?', 'answer' => 'Log scans become prohibitively expensive after long uptime', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Log scans become prohibitively expensive after long uptime', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Increased disk I/O due to frequent page copying', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Shared locks cannot be used', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'View serializability cannot be ensured', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following function of operating system is categorized under process management?', 'answer' => 'Allocates the processor (CPU) to a process', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Allocates the device in the efficient way', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'De-allocates the resources.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Allocates the memory when the process requests it to do so.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Allocates the processor (CPU) to a process', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is TRUE?', 'answer' => 'Every regular language is context-free.', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Every regular language is context-free.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Every context-free language is regular.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Every context-sensitive language is regular.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Every recursively enumerable language is recursive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '____________ is a data transfer method in computer organization and architecture that allows an I/O device to transfer data directly to or from memory without the involvement of the CPU.', 'answer' => 'Direct Memory Access (DMA)', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Asynchronous data transfer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Direct Memory Access (DMA)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Interrupt-driven transfer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Programmed I/O transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following php method is used to retrieve the information from the form control through the parameters sent in the URL?', 'answer' => '$_GET[]', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => '$_REQUEST[]', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '$_POST[]', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '$_GET[]', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'isset()', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement is NOT true about digital signature?', 'answer' => 'In digital signature Sender encrypts message with its public key', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Digital signature is not encryption algorithm', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'In digital signature Sender encrypts message with its private key', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In digital signature Sender encrypts message with its public key', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Digital signature provides authentication services', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following ip address class uses first two octets for network addresses and last two for host addressing?', 'answer' => 'Class B', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Class C', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Class D', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Class A', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Class B', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following best defines a heuristic in the context of AI search?', 'answer' => 'A function that estimates how close a state is to the goal', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'A function that estimates how close a state is to the goal', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'A guaranteed optimal path to the goal', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A method that always avoids revisiting states', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A brute-force enumeration of all possible states', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following party performs the technical evaluation work, using the evidence supplied by the developers, and additional testing of the product, to confirm that it satisfies the functional and assurance requirements specified in the security target?', 'answer' => 'Evaluator', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Evaluator', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Certifier', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sponsor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Developer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that you have a huge company like university; bank industry, etc. have their own data center to store and control the different type of the data. Which type of RAID technology is the most preferable to use?', 'answer' => 'RAID level1', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'RAID level 3', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'RAID level1', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'RAID level 2', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'RAID level 0', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which analysis technique is INAPPROPRIATE for determining the lower bound of comparison-based sorting, and why?', 'answer' => 'Recurrence relations — because sorting isn’t naturally recursive', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Decision tree model — because it assumes only array indexing is allowed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Recurrence relations — because sorting isn’t naturally recursive', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Asymptotic analysis — because it ignores constants', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decision tree model — because it gives an information-theoretic lower bound of Ω(𝑛log⁡𝑛)Ω(nlogn)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In CSS, which property is used to change the text color of an element?', 'answer' => 'color', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'text-color', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'font-color', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'color', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Foreground', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the flowing function which one is used to create the table', 'answer' => 'CREATE TABLE table_name (column_name, column type);', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'CREATE table_name (column_name, column type);', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'CREATE table_name (column_type, column name);', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'CREATE TABLE table_name (column_name, column type);', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'CREATE TABLE table_name (column_type, column name);', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary function of an operating system?', 'answer' => 'To act as an intermediary between users and computer hardware', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'To connect to the internet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To create documents and spreadsheets', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To design computer hardware', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To act as an intermediary between users and computer hardware', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'How much time units or T( n) taken to compute the following piece of code? int total(int n) { ini int sum=0; for (int i=1;i', 'answer' => '6n+2', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => '5n+5', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '4n2+4', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '6n+2', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '4n+4', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An object oriented principle that contains information in an object, exposing only selected information is____________.', 'answer' => 'Encapsulation', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Abstraction', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inheritance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Polymorphism', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encapsulation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Stack is follows ____policy:', 'answer' => 'LIFO', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'LIFO', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'FIFO', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'FILO', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'FCFS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the following alternatives which one is FALSE about database system?', 'answer' => 'It is very difficult to protect a file under the system', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'It is very difficult to protect a file under the system', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'In database system the user is not required to write the procedures', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In database system, DBMS provides a good protection mechanism.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It contains a wide variety of sophisticated techniques to store and retrieve the data.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is categorized under Log based Recovery Techniques in database?', 'answer' => 'ARIES Recovery Algorithm', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Recovery in Multi-database Systems', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ARIES Recovery Algorithm', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Shadow Paging Technique', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Deferred Database Modification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the first step to convert context free grammar (CFG) into Greibach Normal Form (GNF)?', 'answer' => 'If the grammar exists left recursion, eliminate it.', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Convert the grammar into CNF', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'If any production rule in the grammar is not in GNF form, convert it.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Convert the grammar into GNF', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'If the grammar exists left recursion, eliminate it.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A user installs a new printer. The OS automatically detects and configures it. This is an example of:', 'answer' => 'Plug-and-play functionality', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Plug-and-play functionality', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Manual driver installation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Manual hardware management', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Resource allocation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT property of an algorithm?', 'answer' => 'Platform dependence', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Finiteness', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Definiteness', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Correctness', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Platform dependence', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which Redundant Array of Independent Disks (RAID) is known by striping with parity and fault tolerance?', 'answer' => 'RAID 5', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'RAID 2', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'RAID 1', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'RAID 5', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'RAID 0', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that you are computer science expert and you need to develop large programs within short period of time. Finally, you have planned to provide portable program to the concerned body. Which type of programming language is preferable for the above scenario?', 'answer' => 'High level', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Low level', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Machine level', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'High level', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Assembly', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of heuristic search strategy that evaluates nodes by combining g ( n), the cost to reach the node, and h ( n.), the cost to get from the node to the goal: f ( n) = g ( n) + h ( n) Since g( n) gives the path cost from the start node to node n, and h( n) is the estimated cost of the cheapest path from n to the goal, we have f ( n) = estimated cost of the cheapest solution through n ?', 'answer' => 'A* search', 'explanation' => 'A* search uses f(n) = g(n) + h(n), combining actual path cost with heuristic estimate to find optimal solutions efficiently.',
                'options' => [
                    ['label' => 'a', 'text' => 'A* search', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Greedy Best-First Search', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Uniform-cost search', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Depth-first search Ans . A* search', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If input is “a” is for syntax tree, which function is used to create tree?', 'answer' => 'mknode(op, left, right)', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'mknode(num, value)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'mkleaf(num, value)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'mkleaf(id, entry)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'mknode(op, left, right)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Suppose Mr. Negesa might act as Mr. Dereje and send message to Registrar X, the registrar might be lead to believe that message indeed come from Mr. Dereje. What types of attack Mr. Negesa has committed?', 'answer' => 'Masquerade', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Denial of service', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Modification of message', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Masquerade', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Replay', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the following statement which one is disadvantage of waterfall model?', 'answer' => 'Not suitable for projects where requirements are at a moderate to high risk of changing', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'model is simple and easy to understand and use', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is easy manage due to the rigidity of the model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Not suitable for projects where requirements are at a moderate to high risk of changing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'In this model phases are processed and completed one at a time', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Consider a directed line(->) from the relationship set advisor to both entity sets instructor and student. This indicates _________ cardinality', 'answer' => 'Many to one', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Many to one', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Many to many', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'One to one', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'One to many', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a system, resources cannot be forcibly taken from processes; they must be released voluntarily. Which deadlock condition does this represent?', 'answer' => 'No Preemption', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'No Preemption', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hold and Wait', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Mutual Exclusion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Circular Wait', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which statement is WRONGLY described about code generation?', 'answer' => 'Code generation can be considered as the start phase of compilation', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Code generation can be considered as the start phase of compilation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The target program is the output of the code generator', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The code generation phase needs complete error-free intermediate code as an input requires', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It used to produce the target code for three-address statements.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '____________is a service that allows organizations and individuals to post a website or a web page onto the Internet.', 'answer' => 'Web hosting', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Web hosting', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Internet service provider', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Web client', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Domain name registration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In singly linked list, the node contains', 'answer' => 'Data and one pointer ( the next node)', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Data and index', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data and one pointer ( the next node)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Only data', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data and two pointers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is non-functional requirement?', 'answer' => 'The system respond to user’s request within 2 second under normal load', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'The system allow user to generate PDF report.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The system respond to user’s request within 2 second under normal load', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The system allow user to store data on relational database', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The system allow user to submit emergency report', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In object design, what does the contract typically includes?', 'answer' => 'Invariants, preconditions, post conditions', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'The class diagram and sequence diagram', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project budget and timeline', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Invariants, preconditions, post conditions', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The use case names and actors role', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following OSI layers is NOT correctly matched to its corresponding data Units (PDU)?', 'answer' => 'Network layer ---> Frame.', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Application layer ---> Data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Transport layer ---> Segment', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Physical layer ---> Bit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which data structure follows LIFO principle?', 'answer' => 'Stacks', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Graphs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Queues', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Stacks', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Trees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Consider the following code snippet class Animal { void sound() { System.out.println("Animal sound"); } } class Dog extends Animal { void sound() { System.out.println("Bark!"); } } Which OOP concept is illustrated when Dog provides its own version of sound?', 'answer' => 'Method overriding', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Method overriding', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Method overloading', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Abstraction', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encapsulation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of grammar is used to generate all possible patterns of strings in a given formal language?', 'answer' => 'Recursively enumerable', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Context-free', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Context-sensitive', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Recursively enumerable', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Regular', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which tool is used to troubleshoot the network connectivity?', 'answer' => 'Ping', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Ipconfig', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ping', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Encryption', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Firewall', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The time complexity for binary search is__________', 'answer' => 'O(logn)', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'O(n*log(n )2)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'O(n2)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'O( n)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'O(logn)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of access specifier is accessible within the same package or subclasses in a different package?', 'answer' => 'Protected', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Public', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Default', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Private', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Protected', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the basic goal of Normalization?', 'answer' => 'To reduce redundancy', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'To decrease data integrity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To reduce redundancy', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To maximize transitive dependency', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To increase dependency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which protocol is mostly used for communication between client and server in a web application?', 'answer' => 'HTTP', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'FTP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'SMTP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'HTTP', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'SSH', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following layers is responsible for encryption, translation and compression?', 'answer' => 'Presentation layer', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Presentation layer', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Data link layer', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Transport layer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Network layer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the extension of JavaScript file?', 'answer' => '.JS', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => '.javaS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '.JS', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '.java', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'CSS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why is perception still a challenge for AI—even though systems can recognize faces?', 'answer' => 'Because perception requires common-sense knowledge and robust natural language understanding in open ended worlds', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Because perception is unrelated to reasoning', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Because AI lacks actuators', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Because perception requires common-sense knowledge and robust natural language understanding in open ended worlds', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Because sensors are too expensive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which service used to translate domain names to ip address?', 'answer' => 'DNS', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'HTTPS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'DHCP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'HTTP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'DNS', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of following monitors incoming and outgoing network traffic and decides whether to allow or block specific traffic based on a defined set of security rules?', 'answer' => 'Firewall', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Intrusion detection system (IDS)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Proxy server', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Virtual Private network', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Firewall', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Consider attributes ID, CITY and NAME. Which one of this can be considered as a super key?', 'answer' => 'CITY, ID', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'NAME', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ID', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'CITY', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'CITY, ID', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'You want to ensure that a method calculateTax() in class Employee cannot be overridden by any subclass. What declaration achieves this?', 'answer' => 'Final double calculateTax(){…}', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Abstract double calculateTax();', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Final double calculateTax(){…}', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Private double calculateTax(){…}', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Static double calculateTax(){…}', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following identifier name is INVALID in C++ programming language?', 'answer' => 'delete', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'delete', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'for_cpp', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'jan2025', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hello', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following UML building block that defines the static part of the model and represents physical and conceptual elements?', 'answer' => 'Structural things', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Structural things', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Behavioral things', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An notational things', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Grouping things', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which scenario is best suited for UDP rather than TCP protocol?', 'answer' => 'Live video streaming', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Live video streaming', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Email transmission', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Downloading the files', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Database update', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of transparency in distributed database system distributes a relation into sub relations where each sub relation is defined by a subset of the columns of the original relation?', 'answer' => 'Vertical', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Replication', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Location', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Horizontal', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Vertical', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In which of the following Learning methods an agent receives feedback in the form of rewards or penalties to maximize cumulative reward?', 'answer' => 'Reinforcement learning', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Supervised learning', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reinforcement learning', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Semi-supervised learning', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Unsupervised learning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'After deploying a new software system, users reports that the system slows during peak hour. Which software quality attribute primarily affected?', 'answer' => 'Performance', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Maintainability', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Performance', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Reliability', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Usability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is WRONGLY stated about an importance of security policy?', 'answer' => 'To use the system in a passive way', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'To help minimize risk.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To ensure the confidentiality, integrity and availability of data.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To coordinate and enforce a security program across an organization.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To use the system in a passive way', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT a task of the lexical analyzer?', 'answer' => 'Generating parse trees', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Generating parse trees', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Correlating errors with line numbers', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Entering identifiers into the symbol table', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stripping whitespace and comments', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which sorting algorithm compares each pair of adjacent elements from the beginning of an array and, if they are in reversed order, swaps them; if at least one swaps has been done, repeat step 1.', 'answer' => 'Bubble sort', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Insertion sort', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bubble sort', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Selection sort', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Shell sort', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following computer security goal prevents the disclosure of sensitive information to unauthorized users or systems on computer networks?', 'answer' => 'Confidentiality', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Confidentiality', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Integrity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cyberspace', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Availability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that you have IPv4 addresses in binary notation 11000001 10000011 00011011 11111111 and you are requested to change into dotted decimal notation. What is the equivalent IP address in decimal dotted notation?', 'answer' => '193.131.27.255', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => '192.174.27.255', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '192.134.67.254', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '193.130.28.254', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '193.131.27.255', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'ou have given that Grammar G1 −({S, A, B}, {a, b}, S, {S → AB, A → a, B → b}). Which one is terminal symbol in the give?', 'answer' => 'a,b', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'a,b', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'S', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'S → AB, A → a, B → b', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'S,A,B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following one is NOT the application of queue in the real world.', 'answer' => 'It is used in Depth First search', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'It is used in operating systems for handling interrupts.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is used to maintain the play list in media players in order', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is used in Depth First search', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It is widely used as waiting lists for a single shared resource', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is disadvantage of circuit switching?', 'answer' => 'Limited scalability', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Predictable performance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Low latency', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Guaranteed bandwidth', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Limited scalability', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A developer stores user login status in both $_SESSION[\'user_id\'] on the server document.cookie = "logged_in=1" on the client An attacker tampers with cookies to set logged_in=1 without authenticating. Which statement is the most accurate?', 'answer' => 'The system is vulnerable — cookie-only checks bypass server session validation', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'The system is vulnerable — cookie-only checks bypass server session validation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The system is secure — session data cannot be forged without the server-side secret', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The system is vulnerable only if session_id is exposed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The system is secure if HTTPS is used,', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The language L = {wwᴿ | w {a, b}*} (even-length palindromes) is:', 'answer' => 'Non-deterministic CFL but not deterministic', 'explanation' => 'b',
                'options' => [
                    ['label' => 'a', 'text' => 'Regular', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Non-deterministic CFL but not deterministic', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Deterministic CFL', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Context-sensitive but not context-free', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '______________is one of the candidate keys chosen by the database designer to uniquely identify the entity set.', 'answer' => 'Primary key', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'Super key', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Candidate key', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Social security key', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Primary key', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statement about function overloading is TRUE?', 'answer' => 'Overload function have same name but different parameters/type', 'explanation' => 'a',
                'options' => [
                    ['label' => 'a', 'text' => 'Overload function have same name but different parameters/type', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Overload function is not supported', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Overload function must have different return type', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Overload function must have the same number of parameters', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How does an operating system improve efficiency in a multi-user environment?', 'answer' => 'By using time-sharing and process scheduling to allocate CPU time fairly among users and processes', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'By allowing only one user to access the system at a time', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'By disabling all background services', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'By using time-sharing and process scheduling to allocate CPU time fairly among users and processes', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'By requiring manual intervention for each task', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not feature of dynamic web page?', 'answer' => 'Contain the same prebuilt content each time the page is loaded', 'explanation' => 'c',
                'options' => [
                    ['label' => 'a', 'text' => 'Contents can be generated on-the-fly', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Changing content or lively', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Contain the same prebuilt content each time the page is loaded', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Ability to connect to a database', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why should form  elements include an associated  with the for attribute?', 'answer' => 'It improves accessibility: screen readers announce the label when the input is focused', 'explanation' => 'd',
                'options' => [
                    ['label' => 'a', 'text' => 'It enables offline form storage', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It encrypts user data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It increases form submission speed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It improves accessibility: screen readers announce the label when the input is focused', 'is_correct' => 1],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'topic_id' => 1, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
