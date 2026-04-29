<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CSExamSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $examTitle = 'Computer Science Exit Exam 2018';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'category_name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', $examTitle)->delete();
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'category_id' => $categoryId,
            'department_id' => 1,
            'is_active' => 1,
            'total_time' => 120,
            'created_by' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        // 3. Questions Data
        $questions = [
            [
                'topic' => 'Computer Science',
                'text' => 'Consider 
nav ul { list-style-type: none; margin: 0; padding: 0; 
} 
What problem does this solve when creating a navigation bar?',
                'explanation' => 'Consider 
nav ul { list-style-type: none; margin: 0; padding: 0; 
} 
What problem does this solve when creating a navigation bar?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Removes bullet points and default spacing, allowing custom layout', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Aligns the navbar to the right of the page', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Adds hover effects to list items', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Converts the list into a dropdown menu', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which AI approach most directly supports understanding biological intelligence behavior as a scientific goal?',
                'explanation' => 'Which AI approach most directly supports understanding biological intelligence behavior as a scientific goal?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Weak AI', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Applied AI', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Cognitive AI', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Strong AI', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In client-server database architecture, what is the primary role of the server?',
                'explanation' => 'In client-server database architecture, what is the primary role of the server?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Provide the GUI for end users', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Initiate all network connections and poll clients for updates', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Store and manage shared data, enforce ACID properties, and process client requests', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Cache all user sessions locally for offline access', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which automaton is powerful enough to recognize the language L = {aⁿbⁿcⁿ | n ≥ 1}?',
                'explanation' => 'Which automaton is powerful enough to recognize the language L = {aⁿbⁿcⁿ | n ≥ 1}?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'DFA', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Linear Bounded Automaton (LBA)', 'is_correct' => true],
                ['label' => 'c', 'text' => 'NFA', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Pushdown Automaton (PDA)', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In two-phase locking (2PL), during which phase may a transaction acquire locks but not release any?',
                'explanation' => 'In two-phase locking (2PL), during which phase may a transaction acquire locks but not release any?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Growing phase', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Commit phase', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Validation phase', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Shrinking phase', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'To extend the connectivity of processor bus we use:',
                'explanation' => 'To extend the connectivity of processor bus we use:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'SCSI', 'is_correct' => false],
                ['label' => 'b', 'text' => 'PCI', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Controllers', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Multi bus', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Combinational circuit differ from sequential circuit primarily because',
                'explanation' => 'Combinational circuit differ from sequential circuit primarily because',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Combinational circuit cannot be built using logic circuit', 'is_correct' => false],
                ['label' => 'b', 'text' => 'The output of combinational circuit depends only on the present input, not on past output.', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Sequential circuit have no feedback while combinational circuit do', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The combinational circuit requires clock signal, but sequential circuit do not', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Why is Greedy Best-First Search not guaranteed to be optimal or complete?',
                'explanation' => 'Why is Greedy Best-First Search not guaranteed to be optimal or complete?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'It ignores path cost g( n) and relies only on h( n)', 'is_correct' => true],
                ['label' => 'b', 'text' => 'It always chooses the shallowest node', 'is_correct' => false],
                ['label' => 'c', 'text' => 'It expands nodes in FIFO order', 'is_correct' => false],
                ['label' => 'd', 'text' => 'It requires full knowledge of the goal state in advance', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'From the following statement which is correct about this pointer in c++?',
                'explanation' => 'From the following statement which is correct about this pointer in c++?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'This pointer passed as hidden argument in all non-static variables of the class.', 'is_correct' => true],
                ['label' => 'b', 'text' => 'This pointer passed as hidden argument in all static variables of the class.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'This pointer passed as hidden argument in all static function of the class.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'This pointer passed as hidden argument in all function of the class.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In class diagram, if class Car has solid diamond points to class Engine, what does this indicates?',
                'explanation' => 'In class diagram, if class Car has solid diamond points to class Engine, what does this indicates?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Car uses Engine temporarily', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Engine can exist independently of the Car', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Engine is the part of Car and cannot exist without it', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Car inherits from Engine', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'The amount of time the algorithm takes on the smallest possible set of inputs is called_____',
                'explanation' => 'The amount of time the algorithm takes on the smallest possible set of inputs is called_____',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Average time', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Small time', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Worst time', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Best time', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'For a weak entity set to be meaningful, it must be associated with another entity set, called the',
                'explanation' => 'For a weak entity set to be meaningful, it must be associated with another entity set, called the',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Identifying set', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Strong entity set', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Neighbor set', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Owner set', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is not the application level service?',
                'explanation' => 'Which one of the following is not the application level service?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Proxies and agents', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Installing a new service', 'is_correct' => true],
                ['label' => 'c', 'text' => 'E-mail configuration', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Quality of service', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'A language that allows the DBA or user to describe and name the entities, attributes, and relationships required for the application is__________',
                'explanation' => 'A language that allows the DBA or user to describe and name the entities, attributes, and relationships required for the application is__________',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Transaction control language (TCL)', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Data control language (DCL)', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Data Manipulation Language (DML)', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Data Definition Language (DDL)', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is linear data structure?',
                'explanation' => 'Which one of the following is linear data structure?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Tree', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Array', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Queue', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Linked list', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What is the main purpose of syntax-directed translation in a compiler?',
                'explanation' => 'What is the main purpose of syntax-directed translation in a compiler?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'To interleave semantic analysis with syntax analysis using attributes attached to grammar symbols', 'is_correct' => true],
                ['label' => 'b', 'text' => 'To generate optimized machine code directly', 'is_correct' => false],
                ['label' => 'c', 'text' => 'To tokenize the source code', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To replace the parser with a finite automaton', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What will be the output of the following program segment? 
public class Calculation { 
public static void main(String[] args) { int sum = 0; for(int j = 1; j<=10; j++) { sum = sum + j; 
} 
System.out.println(+sum); 
}',
                'explanation' => '',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => '55', 'is_correct' => true],
                ['label' => 'b', 'text' => '44', 'is_correct' => false],
                ['label' => 'c', 'text' => '33', 'is_correct' => false],
                ['label' => 'd', 'text' => '66', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which keyword is used in Java to create a subclass that inherits from a superclass?',
                'explanation' => 'Which keyword is used in Java to create a subclass that inherits from a superclass?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Inherits', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Superclass', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Extends', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Implements', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What is the output of the following C++ code fragment? 
Int a=6, b=8; 
Int x=2, y=4; 
Int c(x>y? (a--; x): (b--; y)); 
Cout<<”a”<<a; 
Cout<<” b=”<<b; Cout <<” c=”<<c;',
                'explanation' => '',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'a=6 b=5 c=4', 'is_correct' => false],
                ['label' => 'b', 'text' => 'a=6 b=7 c=5', 'is_correct' => false],
                ['label' => 'c', 'text' => 'a=8 b=6 c=5', 'is_correct' => false],
                ['label' => 'd', 'text' => 'a=6 b=7 c=4', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => '___________is a collection of related fields that can be treated as a unit by some application program.',
                'explanation' => '___________is a collection of related fields that can be treated as a unit by some application program.',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Rows', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Field', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Record', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Database', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Straight directed translation uses:',
                'explanation' => 'Straight directed translation uses:',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Purely lexical rules', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Backtracking algorithms', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Grammar without attributes', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Grammar with sematic rule', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is the first operation or step in CPU instruction cycle?',
                'explanation' => 'Which one of the following is the first operation or step in CPU instruction cycle?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Executing the instruction', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Handling interrupt', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Decoding the instruction', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Fetching the instruction', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which search strategy tries to expand the node that is closest to the goal, on the grounds that this is likely to lead to a solution quickly; Thus, it evaluates nodes by using just the heuristic function: f ( n) = h ( n).',
                'explanation' => 'Which search strategy tries to expand the node that is closest to the goal, on the grounds that this is likely to lead to a solution quickly; Thus, it evaluates nodes by using just the heuristic function: f ( n) = h ( n).',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Uniform-cost search', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Greedy best-first search', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Depth-first search', 'is_correct' => false],
                ['label' => 'd', 'text' => 'A* search', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is a top-down parser without backtracking?',
                'explanation' => 'Which one of the following is a top-down parser without backtracking?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'LR parser', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Brute force parser', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Operator precedence parser', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Predictive parser', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'How many layers are there in OSI reference model?',
                'explanation' => 'How many layers are there in OSI reference model?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => '7', 'is_correct' => true],
                ['label' => 'b', 'text' => '6', 'is_correct' => false],
                ['label' => 'c', 'text' => '5', 'is_correct' => false],
                ['label' => 'd', 'text' => '4', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is a computer structural component that provides for communication among CPU, main memory and I/O?',
                'explanation' => 'Which one of the following is a computer structural component that provides for communication among CPU, main memory and I/O?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'System unit', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Computer network', 'is_correct' => false],
                ['label' => 'c', 'text' => 'CPU', 'is_correct' => false],
                ['label' => 'd', 'text' => 'System interconnection', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Assume that we are able to specify that Mr. Getahun can view the database record, but cannot change the value of the record. Which security management technique was used in this scenario?',
                'explanation' => 'Assume that we are able to specify that Mr. Getahun can view the database record, but cannot change the value of the record. Which security management technique was used in this scenario?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Access Control', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Availability', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Non-repudiation', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Integrity', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Suppose, a developer proposes using deferred update with no checkpoints in a hightransaction OLTP system. What is the most serious drawback?',
                'explanation' => 'Suppose, a developer proposes using deferred update with no checkpoints in a hightransaction OLTP system. What is the most serious drawback?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Log scans become prohibitively expensive after long uptime', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Increased disk I/O due to frequent page copying', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Shared locks cannot be used', 'is_correct' => false],
                ['label' => 'd', 'text' => 'View serializability cannot be ensured', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following function of operating system is categorized under process management?',
                'explanation' => 'Which one of the following function of operating system is categorized under process management?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Allocates the device in the efficient way', 'is_correct' => false],
                ['label' => 'b', 'text' => 'De-allocates the resources.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Allocates the memory when the process requests it to do so.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Allocates the processor (CPU) to a process', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following statements is TRUE?',
                'explanation' => 'Which of the following statements is TRUE?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Every regular language is context-free.', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Every context-free language is regular.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Every context-sensitive language is regular.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Every recursively enumerable language is recursive', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => '____________ is a data transfer method in computer organization and architecture that allows an I/O device to transfer data directly to or from memory without the involvement of the CPU.',
                'explanation' => '____________ is a data transfer method in computer organization and architecture that allows an I/O device to transfer data directly to or from memory without the involvement of the CPU.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Asynchronous data transfer', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Direct Memory Access (DMA)', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Interrupt-driven transfer', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Programmed I/O transfer', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following php method is used to retrieve the information from the form control through the parameters sent in the URL?',
                'explanation' => 'Which one of the following php method is used to retrieve the information from the form control through the parameters sent in the URL?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => '$_REQUEST[]', 'is_correct' => false],
                ['label' => 'b', 'text' => '$_POST[]', 'is_correct' => false],
                ['label' => 'c', 'text' => '$_GET[]', 'is_correct' => true],
                ['label' => 'd', 'text' => 'isset()', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which statement is NOT true about digital signature?',
                'explanation' => 'Which statement is NOT true about digital signature?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Digital signature is not encryption algorithm', 'is_correct' => false],
                ['label' => 'b', 'text' => 'In digital signature Sender encrypts message with its private key', 'is_correct' => false],
                ['label' => 'c', 'text' => 'In digital signature Sender encrypts message with its public key', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Digital signature provides authentication services', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following ip address class uses first two octets for network addresses and last two for host addressing?',
                'explanation' => 'Which one of the following ip address class uses first two octets for network addresses and last two for host addressing?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Class C', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Class D', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Class A', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Class B', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following best defines a heuristic in the context of AI search?',
                'explanation' => 'Which of the following best defines a heuristic in the context of AI search?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'A function that estimates how close a state is to the goal', 'is_correct' => true],
                ['label' => 'b', 'text' => 'A guaranteed optimal path to the goal', 'is_correct' => false],
                ['label' => 'c', 'text' => 'A method that always avoids revisiting states', 'is_correct' => false],
                ['label' => 'd', 'text' => 'A brute-force enumeration of all possible states', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following party performs the technical evaluation work, using the evidence supplied by the developers, and additional testing of the product, to confirm that it satisfies the functional and assurance requirements specified in the security target?',
                'explanation' => 'Which one of the following party performs the technical evaluation work, using the evidence supplied by the developers, and additional testing of the product, to confirm that it satisfies the functional and assurance requirements specified in the security target?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Evaluator', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Certifier', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Sponsor', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Developer', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Assume that you have a huge company like university; bank industry, etc. have their own data center to store and control the different type of the data. Which type of RAID technology is the most preferable to use?',
                'explanation' => 'Assume that you have a huge company like university; bank industry, etc. have their own data center to store and control the different type of the data. Which type of RAID technology is the most preferable to use?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'RAID level 3', 'is_correct' => false],
                ['label' => 'b', 'text' => 'RAID level1', 'is_correct' => true],
                ['label' => 'c', 'text' => 'RAID level 2', 'is_correct' => false],
                ['label' => 'd', 'text' => 'RAID level 0', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which analysis technique is INAPPROPRIATE for determining the lower bound of comparison-based sorting, and why?',
                'explanation' => 'Which analysis technique is INAPPROPRIATE for determining the lower bound of comparison-based sorting, and why?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Decision tree model — because it assumes only array indexing is allowed', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Recurrence relations — because sorting isn’t naturally recursive', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Asymptotic analysis — because it ignores constants', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Decision tree model — because it gives an information-theoretic lower bound of Ω(𝑛log⁡𝑛)Ω(nlogn)', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In CSS, which property is used to change the text color of an element?',
                'explanation' => 'In CSS, which property is used to change the text color of an element?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'text-color', 'is_correct' => false],
                ['label' => 'b', 'text' => 'font-color', 'is_correct' => false],
                ['label' => 'c', 'text' => 'color', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Foreground', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'From the flowing function which one is used to create the table',
                'explanation' => '',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'CREATE table_name (column_name, column type);', 'is_correct' => false],
                ['label' => 'b', 'text' => 'CREATE table_name (column_type, column name);', 'is_correct' => false],
                ['label' => 'c', 'text' => 'CREATE TABLE table_name (column_name, column type);', 'is_correct' => true],
                ['label' => 'd', 'text' => 'CREATE TABLE table_name (column_type, column name);', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What is the primary function of an operating system?',
                'explanation' => 'What is the primary function of an operating system?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'To connect to the internet', 'is_correct' => false],
                ['label' => 'b', 'text' => 'To create documents and spreadsheets', 'is_correct' => false],
                ['label' => 'c', 'text' => 'To design computer hardware', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To act as an intermediary between users and computer hardware', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'How much time units or T( n) taken to compute the following piece of code? 
int total(int n) 
{ 
ini 
int sum=0;  
for (int i=1;i<=n;i++) 
 
      sum=sum+1; 
 
 return sum; 
 
 }',
                'explanation' => 'How much time units or T( n) taken to compute the following piece of code? 
int total(int n) 
{ 
ini 
int sum=0;  
for (int i=1;i<=n;i++) 
 
      sum=sum+1; 
 
 return sum; 
 
 }',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => '5n+5', 'is_correct' => false],
                ['label' => 'b', 'text' => '4n2+4', 'is_correct' => false],
                ['label' => 'c', 'text' => '6n+2', 'is_correct' => true],
                ['label' => 'd', 'text' => '4n+4', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'An object oriented principle that contains information in an object, exposing only selected information is____________.',
                'explanation' => 'An object oriented principle that contains information in an object, exposing only selected information is____________.',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Abstraction', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Inheritance', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Polymorphism', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Encapsulation', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Stack is follows ____policy:',
                'explanation' => 'Stack is follows ____policy:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'LIFO', 'is_correct' => true],
                ['label' => 'b', 'text' => 'FIFO', 'is_correct' => false],
                ['label' => 'c', 'text' => 'FILO', 'is_correct' => false],
                ['label' => 'd', 'text' => 'FCFS', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'From the following alternatives which one is FALSE about database system?',
                'explanation' => 'From the following alternatives which one is FALSE about database system?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'It is very difficult to protect a file under the system', 'is_correct' => true],
                ['label' => 'b', 'text' => 'In database system the user is not required to write the procedures', 'is_correct' => false],
                ['label' => 'c', 'text' => 'In database system, DBMS provides a good protection mechanism.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'It contains a wide variety of sophisticated techniques to store and retrieve the data.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is categorized under Log based Recovery Techniques in database?',
                'explanation' => 'Which one of the following is categorized under Log based Recovery Techniques in database?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Recovery in Multi-database Systems', 'is_correct' => false],
                ['label' => 'b', 'text' => 'ARIES Recovery Algorithm', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Shadow Paging Technique', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Deferred Database Modification', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What is the first step to convert context free grammar (CFG) into Greibach Normal Form (GNF)?',
                'explanation' => 'What is the first step to convert context free grammar (CFG) into Greibach Normal Form (GNF)?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Convert the grammar into CNF', 'is_correct' => false],
                ['label' => 'b', 'text' => 'If any production rule in the grammar is not in GNF form, convert it.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Convert the grammar into GNF', 'is_correct' => false],
                ['label' => 'd', 'text' => 'If the grammar exists left recursion, eliminate it.', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'A user installs a new printer. The OS automatically detects and configures it. This is an example of:',
                'explanation' => 'A user installs a new printer. The OS automatically detects and configures it. This is an example of:',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Plug-and-play functionality', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Manual driver installation', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Manual hardware management', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Resource allocation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following is NOT property of an algorithm?',
                'explanation' => 'Which of the following is NOT property of an algorithm?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Finiteness', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Definiteness', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Correctness', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Platform dependence', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which Redundant Array of Independent Disks (RAID) is known by striping with parity and fault tolerance?',
                'explanation' => 'Which Redundant Array of Independent Disks (RAID) is known by striping with parity and fault tolerance?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'RAID 2', 'is_correct' => false],
                ['label' => 'b', 'text' => 'RAID 1', 'is_correct' => false],
                ['label' => 'c', 'text' => 'RAID 5', 'is_correct' => true],
                ['label' => 'd', 'text' => 'RAID 0', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Assume that you are computer science expert and you need to develop large programs within short period of time. Finally, you have planned to provide portable program to the concerned body. Which type of programming language is preferable for the above scenario?',
                'explanation' => 'Assume that you are computer science expert and you need to develop large programs within short period of time. Finally, you have planned to provide portable program to the concerned body. Which type of programming language is preferable for the above scenario?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Low level', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Machine level', 'is_correct' => false],
                ['label' => 'c', 'text' => 'High level', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Assembly', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which type of heuristic search strategy that evaluates nodes by combining g ( n), the cost to reach the node, and h ( n.), the cost to get from the node to the goal: f ( n) = g ( n) + h ( n) Since g( n) gives the path cost from the start node to node n, and h( n) is the estimated cost of the cheapest path from n to the goal, we have f ( n) = estimated cost of the cheapest solution through n ?',
                'explanation' => 'Which type of heuristic search strategy that evaluates nodes by combining g ( n), the cost to reach the node, and h ( n.), the cost to get from the node to the goal: f ( n) = g ( n) + h ( n) Since g( n) gives the path cost from the start node to node n, and h( n) is the estimated cost of the cheapest path from n to the goal, we have f ( n) = estimated cost of the cheapest solution through n ?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'A* search', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Greedy Best-First Search', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Uniform-cost search', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Depth-first search 
Ans . A* search', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'If input is “a” is for syntax tree, which function is used to create tree?',
                'explanation' => 'If input is “a” is for syntax tree, which function is used to create tree?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'mknode(num, value)', 'is_correct' => false],
                ['label' => 'b', 'text' => 'mkleaf(num, value)', 'is_correct' => false],
                ['label' => 'c', 'text' => 'mkleaf(id, entry)', 'is_correct' => false],
                ['label' => 'd', 'text' => 'mknode(op, left, right)', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Suppose Mr. Negesa might act as Mr. Dereje and send message to Registrar X, the registrar might be lead to believe that message indeed come from Mr. Dereje. What types of attack Mr. Negesa has committed?',
                'explanation' => 'Suppose Mr. Negesa might act as Mr. Dereje and send message to Registrar X, the registrar might be lead to believe that message indeed come from Mr. Dereje. What types of attack Mr. Negesa has committed?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Denial of service', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Modification of message', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Masquerade', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Replay', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'From the following statement which one is disadvantage of waterfall model?',
                'explanation' => 'From the following statement which one is disadvantage of waterfall model?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'model is simple and easy to understand and use', 'is_correct' => false],
                ['label' => 'b', 'text' => 'It is easy manage due to the rigidity of the model', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Not suitable for projects where requirements are at a moderate to high risk of changing', 'is_correct' => true],
                ['label' => 'd', 'text' => 'In this model phases are processed and completed one at a time', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Consider a directed line(->) from the relationship set advisor to both entity sets instructor and student. This indicates _________ cardinality',
                'explanation' => 'Consider a directed line(->) from the relationship set advisor to both entity sets instructor and student. This indicates _________ cardinality',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Many to one', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Many to many', 'is_correct' => false],
                ['label' => 'c', 'text' => 'One to one', 'is_correct' => false],
                ['label' => 'd', 'text' => 'One to many', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In a system, resources cannot be forcibly taken from processes; they must be released voluntarily. Which deadlock condition does this represent?',
                'explanation' => 'In a system, resources cannot be forcibly taken from processes; they must be released voluntarily. Which deadlock condition does this represent?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'No Preemption', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Hold and Wait', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Mutual Exclusion', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Circular Wait', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which statement is WRONGLY described about code generation?',
                'explanation' => 'Which statement is WRONGLY described about code generation?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Code generation can be considered as the start phase of compilation', 'is_correct' => true],
                ['label' => 'b', 'text' => 'The target program is the output of the code generator', 'is_correct' => false],
                ['label' => 'c', 'text' => 'The code generation phase needs complete error-free intermediate code as an input requires', 'is_correct' => false],
                ['label' => 'd', 'text' => 'It used to produce the target code for three-address statements.', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => '____________is a service that allows organizations and individuals to post a website or a web page onto the Internet.',
                'explanation' => '____________is a service that allows organizations and individuals to post a website or a web page onto the Internet.',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Web hosting', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Internet service provider', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Web client', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Domain name registration', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In singly linked list, the node contains',
                'explanation' => 'In singly linked list, the node contains',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Data and index', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Data and one pointer ( the next node)', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Only data', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Data and two pointers', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following statement is non-functional requirement?',
                'explanation' => 'Which of the following statement is non-functional requirement?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'The system allow user to generate PDF report.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'The system respond to user’s request within 2 second under normal load', 'is_correct' => true],
                ['label' => 'c', 'text' => 'The system allow user to store data on relational database', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The system allow user to submit emergency report', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In object design, what does the contract typically includes?',
                'explanation' => 'In object design, what does the contract typically includes?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'The class diagram and sequence diagram', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Project budget and timeline', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Invariants, preconditions, post conditions', 'is_correct' => true],
                ['label' => 'd', 'text' => 'The use case names and actors role', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following OSI layers is NOT correctly matched to its corresponding data Units (PDU)?',
                'explanation' => 'Which of the following OSI layers is NOT correctly matched to its corresponding data Units (PDU)?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Application layer ---> Data', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Transport layer ---> Segment', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Physical layer ---> Bit', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Network layer ---> Frame', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which data structure follows LIFO principle?',
                'explanation' => 'Which data structure follows LIFO principle?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Graphs', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Queues', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Stacks', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Trees', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Consider the following code snippet class Animal { void sound() { System.out.println("Animal sound"); } } class Dog extends Animal { void sound() { System.out.println("Bark!"); } } 
Which OOP concept is illustrated when Dog provides its own version of sound?',
                'explanation' => '',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Method overriding', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Method overloading', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Abstraction', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Encapsulation', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which type of grammar is used to generate all possible patterns of strings in a given formal language?',
                'explanation' => 'Which type of grammar is used to generate all possible patterns of strings in a given formal language?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Context-free', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Context-sensitive', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Recursively enumerable', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Regular', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which tool is used to troubleshoot the network connectivity?',
                'explanation' => 'Which tool is used to troubleshoot the network connectivity?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Ipconfig', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Ping', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Encryption', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Firewall', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'The time complexity for binary search is__________',
                'explanation' => 'The time complexity for binary search is__________',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'O(n*log(n )2)', 'is_correct' => false],
                ['label' => 'b', 'text' => 'O(n2)', 'is_correct' => false],
                ['label' => 'c', 'text' => 'O( n)', 'is_correct' => false],
                ['label' => 'd', 'text' => 'O(logn)', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which type of access specifier is accessible within the same package or subclasses in a different package?',
                'explanation' => 'Which type of access specifier is accessible within the same package or subclasses in a different package?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Public', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Default', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Private', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Protected', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What is the basic goal of Normalization?',
                'explanation' => 'What is the basic goal of Normalization?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'To decrease data integrity', 'is_correct' => false],
                ['label' => 'b', 'text' => 'To reduce redundancy', 'is_correct' => true],
                ['label' => 'c', 'text' => 'To maximize transitive dependency', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To increase dependency', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which protocol is mostly used for communication between client and server in a web application?',
                'explanation' => 'Which protocol is mostly used for communication between client and server in a web application?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'FTP', 'is_correct' => false],
                ['label' => 'b', 'text' => 'SMTP', 'is_correct' => false],
                ['label' => 'c', 'text' => 'HTTP', 'is_correct' => true],
                ['label' => 'd', 'text' => 'SSH', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following layers is responsible for encryption, translation and compression?',
                'explanation' => 'Which of the following layers is responsible for encryption, translation and compression?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Presentation layer', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Data link layer', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Transport layer', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Network layer', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'What is the extension of JavaScript file?',
                'explanation' => 'What is the extension of JavaScript file?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => '.javaS', 'is_correct' => false],
                ['label' => 'b', 'text' => '.JS', 'is_correct' => true],
                ['label' => 'c', 'text' => '.java', 'is_correct' => false],
                ['label' => 'd', 'text' => 'CSS', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Why is perception still a challenge for AI—even though systems can recognize faces?',
                'explanation' => 'Why is perception still a challenge for AI—even though systems can recognize faces?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Because perception is unrelated to reasoning', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Because AI lacks actuators', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Because perception requires common-sense knowledge and robust natural language understanding in open ended worlds', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Because sensors are too expensive', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which service used to translate domain names to ip address?',
                'explanation' => 'Which service used to translate domain names to ip address?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'HTTPS', 'is_correct' => false],
                ['label' => 'b', 'text' => 'DHCP', 'is_correct' => false],
                ['label' => 'c', 'text' => 'HTTP', 'is_correct' => false],
                ['label' => 'd', 'text' => 'DNS', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of following monitors incoming and outgoing network traffic and decides whether to allow or block specific traffic based on a defined set of security rules?',
                'explanation' => 'Which one of following monitors incoming and outgoing network traffic and decides whether to allow or block specific traffic based on a defined set of security rules?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Intrusion detection system (IDS)', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Proxy server', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Virtual Private network', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Firewall', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Consider attributes ID, CITY and NAME. Which one of this can be considered as a super key?',
                'explanation' => 'Consider attributes ID, CITY and NAME. Which one of this can be considered as a super key?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'NAME', 'is_correct' => false],
                ['label' => 'b', 'text' => 'ID', 'is_correct' => false],
                ['label' => 'c', 'text' => 'CITY', 'is_correct' => false],
                ['label' => 'd', 'text' => 'CITY, ID', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'You want to ensure that a method calculateTax() in class Employee cannot be overridden by any subclass. What declaration achieves this?',
                'explanation' => 'You want to ensure that a method calculateTax() in class Employee cannot be overridden by any subclass. What declaration achieves this?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Abstract double calculateTax();', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Final double calculateTax(){…}', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Private double calculateTax(){…}', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Static double calculateTax(){…}', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following identifier name is INVALID in C++ programming language?',
                'explanation' => 'Which one of the following identifier name is INVALID in C++ programming language?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'delete', 'is_correct' => true],
                ['label' => 'b', 'text' => 'for_cpp', 'is_correct' => false],
                ['label' => 'c', 'text' => 'jan2025', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Hello', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following UML building block that defines the static part of the model and represents physical and conceptual elements?',
                'explanation' => 'Which one of the following UML building block that defines the static part of the model and represents physical and conceptual elements?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Structural things', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Behavioral things', 'is_correct' => false],
                ['label' => 'c', 'text' => 'An notational things', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Grouping things', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which scenario is best suited for UDP rather than TCP protocol?',
                'explanation' => 'Which scenario is best suited for UDP rather than TCP protocol?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Live video streaming', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Email transmission', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Downloading the files', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Database update', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which type of transparency in distributed database system distributes a relation into sub relations where each sub relation is defined by a subset of the columns of the original relation?',
                'explanation' => 'Which type of transparency in distributed database system distributes a relation into sub relations where each sub relation is defined by a subset of the columns of the original relation?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Replication', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Location', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Horizontal', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Vertical', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'In which of the following Learning methods an agent receives feedback in the form of rewards or penalties to maximize cumulative reward?',
                'explanation' => 'In which of the following Learning methods an agent receives feedback in the form of rewards or penalties to maximize cumulative reward?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Supervised learning', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Reinforcement learning', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Semi-supervised learning', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Unsupervised learning', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'After deploying a new software system, users reports that the system slows during peak hour. Which software quality attribute primarily affected?',
                'explanation' => 'After deploying a new software system, users reports that the system slows during peak hour. Which software quality attribute primarily affected?',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Maintainability', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Performance', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Reliability', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Usability', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is WRONGLY stated about an importance of security policy?',
                'explanation' => 'Which one of the following is WRONGLY stated about an importance of security policy?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'To help minimize risk.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'To ensure the confidentiality, integrity and availability of data.', 'is_correct' => false],
                ['label' => 'c', 'text' => 'To coordinate and enforce a security program across an organization.', 'is_correct' => false],
                ['label' => 'd', 'text' => 'To use the system in a passive way', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following is NOT a task of the lexical analyzer?',
                'explanation' => 'Which of the following is NOT a task of the lexical analyzer?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Generating parse trees', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Correlating errors with line numbers', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Entering identifiers into the symbol table', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Stripping whitespace and comments', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which sorting algorithm compares each pair of adjacent elements from the beginning of an array and, if they are in reversed order, swaps them; if at least one swaps has been done, repeat step 1.',
                'explanation' => 'Which sorting algorithm compares each pair of adjacent elements from the beginning of an array and, if they are in reversed order, swaps them; if at least one swaps has been done, repeat step 1.',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Insertion sort', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Bubble sort', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Selection sort', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Shell sort', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following computer security goal prevents the disclosure of sensitive information to unauthorized users or systems on computer networks?',
                'explanation' => 'Which one of the following computer security goal prevents the disclosure of sensitive information to unauthorized users or systems on computer networks?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Confidentiality', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Integrity', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Cyberspace', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Availability', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Assume that you have IPv4 addresses in binary notation 11000001 10000011 00011011 11111111 and you are requested to change into dotted decimal notation. What is the equivalent IP address in decimal dotted notation?',
                'explanation' => 'Assume that you have IPv4 addresses in binary notation 11000001 10000011 00011011 11111111 and you are requested to change into dotted decimal notation. What is the equivalent IP address in decimal dotted notation?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => '192.174.27.255', 'is_correct' => false],
                ['label' => 'b', 'text' => '192.134.67.254', 'is_correct' => false],
                ['label' => 'c', 'text' => '193.130.28.254', 'is_correct' => false],
                ['label' => 'd', 'text' => '193.131.27.255', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'ou have given that Grammar G1 −({S, A, B}, {a, b}, S, {S → AB, A → a, B → b}). Which one is terminal symbol in the give?',
                'explanation' => 'ou have given that Grammar G1 −({S, A, B}, {a, b}, S, {S → AB, A → a, B → b}). Which one is terminal symbol in the give?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'a,b', 'is_correct' => true],
                ['label' => 'b', 'text' => 'S', 'is_correct' => false],
                ['label' => 'c', 'text' => 'S → AB, A → a, B → b', 'is_correct' => false],
                ['label' => 'd', 'text' => 'S,A,B', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Among the following one is NOT the application of queue in the real world.',
                'explanation' => 'Among the following one is NOT the application of queue in the real world.',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'It is used in operating systems for handling interrupts.', 'is_correct' => false],
                ['label' => 'b', 'text' => 'It is used to maintain the play list in media players in order', 'is_correct' => false],
                ['label' => 'c', 'text' => 'It is used in Depth First search', 'is_correct' => true],
                ['label' => 'd', 'text' => 'It is widely used as waiting lists for a single shared resource', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is disadvantage of circuit switching?',
                'explanation' => 'Which one of the following is disadvantage of circuit switching?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Predictable performance', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Low latency', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Guaranteed bandwidth', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Limited scalability', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'A developer stores user login status in both 
$_SESSION[\'user_id\'] on the server document.cookie = "logged_in=1" on the client 
An attacker tampers with cookies to set logged_in=1 without authenticating. Which statement is the most accurate?',
                'explanation' => 'A developer stores user login status in both 
$_SESSION[\'user_id\'] on the server document.cookie = "logged_in=1" on the client 
An attacker tampers with cookies to set logged_in=1 without authenticating. Which statement is the most accurate?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'The system is vulnerable — cookie-only checks bypass server session validation', 'is_correct' => true],
                ['label' => 'b', 'text' => 'The system is secure — session data cannot be forged without the server-side secret', 'is_correct' => false],
                ['label' => 'c', 'text' => 'The system is vulnerable only if session_id is exposed', 'is_correct' => false],
                ['label' => 'd', 'text' => 'The system is secure if HTTPS is used,', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'The language L = {wwᴿ | w   {a, b}*} (even-length palindromes) is:',
                'explanation' => 'The language L = {wwᴿ | w   {a, b}*} (even-length palindromes) is:',
                'answer' => 'b',
                'options' => [
                ['label' => 'a', 'text' => 'Regular', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Non-deterministic CFL but not deterministic', 'is_correct' => true],
                ['label' => 'c', 'text' => 'Deterministic CFL', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Context-sensitive but not context-free', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => '______________is one of the candidate keys chosen by the database designer to uniquely identify the entity set.',
                'explanation' => '______________is one of the candidate keys chosen by the database designer to uniquely identify the entity set.',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'Super key', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Candidate key', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Social security key', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Primary key', 'is_correct' => true],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which of the following statement about function overloading is TRUE?',
                'explanation' => 'Which of the following statement about function overloading is TRUE?',
                'answer' => 'a',
                'options' => [
                ['label' => 'a', 'text' => 'Overload function have same name but different parameters/type', 'is_correct' => true],
                ['label' => 'b', 'text' => 'Overload function is not supported', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Overload function must have different return type', 'is_correct' => false],
                ['label' => 'd', 'text' => 'Overload function must have the same number of parameters', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'How does an operating system improve efficiency in a multi-user environment?',
                'explanation' => 'How does an operating system improve efficiency in a multi-user environment?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'By allowing only one user to access the system at a time', 'is_correct' => false],
                ['label' => 'b', 'text' => 'By disabling all background services', 'is_correct' => false],
                ['label' => 'c', 'text' => 'By using time-sharing and process scheduling to allocate CPU time fairly among users and processes', 'is_correct' => true],
                ['label' => 'd', 'text' => 'By requiring manual intervention for each task', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Which one of the following is not feature of dynamic web page?',
                'explanation' => 'Which one of the following is not feature of dynamic web page?',
                'answer' => 'c',
                'options' => [
                ['label' => 'a', 'text' => 'Contents can be generated on-the-fly', 'is_correct' => false],
                ['label' => 'b', 'text' => 'Changing content or lively', 'is_correct' => false],
                ['label' => 'c', 'text' => 'Contain the same prebuilt content each time the page is loaded', 'is_correct' => true],
                ['label' => 'd', 'text' => 'Ability to connect to a database', 'is_correct' => false],
                ]
            ],
            [
                'topic' => 'Computer Science',
                'text' => 'Why should form <input> elements include an associated <label> with the for attribute?',
                'explanation' => 'Why should form <input> elements include an associated <label> with the for attribute?',
                'answer' => 'd',
                'options' => [
                ['label' => 'a', 'text' => 'It enables offline form storage', 'is_correct' => false],
                ['label' => 'b', 'text' => 'It encrypts user data', 'is_correct' => false],
                ['label' => 'c', 'text' => 'It increases form submission speed', 'is_correct' => false],
                ['label' => 'd', 'text' => 'It improves accessibility: screen readers announce the label when the input is focused', 'is_correct' => true],
                ]
            ],
        ];

        // 4. Insert Questions and Options
        foreach ($questions as $qData) {
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (!$topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            foreach ($qData['options'] as $opt) {
                DB::table('question_options')->insertOrIgnore([
                    'question_id' => $questionId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
    }
}