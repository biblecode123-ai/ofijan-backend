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
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "Which AI approach most directly supports understanding biological intelligence behavior as a scientific goal?", 'answer' => "c", 'explanation' => "Cognitive AI",
                'options' => [
                ]
            ],
            [
                'question_text' => "In client-server database architecture, what is the primary role of the server?", 'answer' => "c", 'explanation' => "Store and manage shared data, enforce ACID properties, and process client requests.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which automaton is powerful enough to recognize the language L = {aⁿbⁿcⁿ | n ≥ 1}?", 'answer' => "b", 'explanation' => "Linear Bounded Automaton (LBA)",
                'options' => [
                ]
            ],
            [
                'question_text' => "In two-phase locking (2PL), during which phase may a transaction acquire locks but not release any?", 'answer' => "a", 'explanation' => "Growing phase",
                'options' => [
                ]
            ],
            [
                'question_text' => "To extend the connectivity of processor bus we use:", 'answer' => "d", 'explanation' => "Multi bus",
                'options' => [
                ]
            ],
            [
                'question_text' => "Combinational circuit differ from sequential circuit primarily because", 'answer' => "b", 'explanation' => "The output of combinational circuit depends only on the present input, not on past output.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Why is Greedy Best-First Search not guaranteed to be optimal or complete?", 'answer' => "a", 'explanation' => "It ignores path cost g(n) and relies only on h(n).",
                'options' => [
                ]
            ],
            [
                'question_text' => "From the following statement which is correct about this pointer in c++?", 'answer' => "a", 'explanation' => "This pointer passed as hidden argument in all non-static variables of the class.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In class diagram, if class Car has solid diamond points to class Engine, what does this indicates?", 'answer' => "c", 'explanation' => "Engine is the part of Car and cannot exist without it.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The amount of time the algorithm takes on the smallest possible set of inputs is called_____", 'answer' => "d", 'explanation' => "Best time",
                'options' => [
                ]
            ],
            [
                'question_text' => "For a weak entity set to be meaningful, it must be associated with another entity set, called the", 'answer' => "b", 'explanation' => "Strong entity set",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is not the application level service?", 'answer' => "b", 'explanation' => "Installing a new service",
                'options' => [
                ]
            ],
            [
                'question_text' => "A language that allows the DBA or user to describe and name the entities, attributes, and relationships required for the application is__________", 'answer' => "d", 'explanation' => "Data Definition Language (DDL)",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is linear data structure?", 'answer' => "b", 'explanation' => "Array",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the main purpose of syntax-directed translation in a compiler?", 'answer' => "a", 'explanation' => "To interleave semantic analysis with syntax analysis using attributes attached to grammar symbols.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which keyword is used in Java to create a subclass that inherits from a superclass?", 'answer' => "c", 'explanation' => "Extends",
                'options' => [
                ]
            ],
            [
                'question_text' => "___________is a collection of related fields that can be treated as a unit by some application program.", 'answer' => "c", 'explanation' => "Record",
                'options' => [
                ]
            ],
            [
                'question_text' => "Straight directed translation uses:", 'answer' => "d", 'explanation' => "Grammar with semantic rule",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is the first operation or step in CPU instruction cycle?", 'answer' => "d", 'explanation' => "Fetching the instruction",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is a top-down parser without backtracking?", 'answer' => "d", 'explanation' => "Predictive parser",
                'options' => [
                ]
            ],
            [
                'question_text' => "How many layers are there in OSI reference model?", 'answer' => "a", 'explanation' => "7",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is a computer structural component that provides for communication among CPU, main memory and I/O?", 'answer' => "d", 'explanation' => "System interconnection",
                'options' => [
                ]
            ],
            [
                'question_text' => "Assume that we are able to specify that Mr. Getahun can view the database record, but cannot change the value of the record. Which security management technique was used in this scenario?", 'answer' => "a", 'explanation' => "Access Control",
                'options' => [
                ]
            ],
            [
                'question_text' => "Suppose, a developer proposes using deferred update with no checkpoints in a hightransaction OLTP system. What is the most serious drawback?", 'answer' => "a", 'explanation' => "Log scans become prohibitively expensive after long uptime.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following function of operating system is categorized under process management?", 'answer' => "d", 'explanation' => "Allocates the processor (CPU) to a process.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following statements is TRUE?", 'answer' => "a", 'explanation' => "Every regular language is context-free.",
                'options' => [
                ]
            ],
            [
                'question_text' => "____________ is a data transfer method in computer organization and architecture that allows an I/O device to transfer data directly to or from memory without the involvement of the CPU.", 'answer' => "b", 'explanation' => "Direct Memory Access (DMA)",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following php method is used to retrieve the information from the form control through the parameters sent in the URL?", 'answer' => "c", 'explanation' => "$_GET[]",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which statement is NOT true about digital signature?", 'answer' => "c", 'explanation' => "In digital signature, Sender encrypts message with its public key.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following ip address class uses first two octets for network addresses and last two for host addressing?", 'answer' => "d", 'explanation' => "Class B",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following best defines a heuristic in the context of AI search?", 'answer' => "a", 'explanation' => "A function that estimates how close a state is to the goal.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following party performs the technical evaluation work, using the evidence supplied by the developers, and additional testing of the product, to confirm that it satisfies the functional and assurance requirements specified in the security target?", 'answer' => "a", 'explanation' => "Evaluator",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which analysis technique is INAPPROPRIATE for determining the lower bound of comparison-based sorting, and why?", 'answer' => "b", 'explanation' => "Recurrence relations — because sorting isn’t naturally recursive.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In CSS, which property is used to change the text color of an element?", 'answer' => "c", 'explanation' => "color",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary function of an operating system?", 'answer' => "d", 'explanation' => "To act as an intermediary between users and computer hardware.",
                'options' => [
                ]
            ],
            [
                'question_text' => "An object oriented principle that contains information in an object, exposing only selected information is____________.", 'answer' => "d", 'explanation' => "Encapsulation",
                'options' => [
                ]
            ],
            [
                'question_text' => "Stack is follows ____policy:", 'answer' => "a", 'explanation' => "LIFO",
                'options' => [
                ]
            ],
            [
                'question_text' => "From the following alternatives which one is FALSE about database system?", 'answer' => "a", 'explanation' => "It is very difficult to protect a file under the system.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is categorized under Log based Recovery Techniques in database?", 'answer' => "b", 'explanation' => "ARIES Recovery Algorithm",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the first step to convert context free grammar (CFG) into Greibach Normal Form (GNF)?", 'answer' => "d", 'explanation' => "If the grammar exists left recursion, eliminate it.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A user installs a new printer. The OS automatically detects and configures it. This is an example of:", 'answer' => "a", 'explanation' => "Plug-and-play functionality",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is NOT property of an algorithm?", 'answer' => "d", 'explanation' => "Platform dependence",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which Redundant Array of Independent Disks (RAID) is known by striping with parity and fault tolerance?", 'answer' => "c", 'explanation' => "RAID 5",
                'options' => [
                ]
            ],
            [
                'question_text' => "Assume that you are computer science expert and you need to develop large programs within short period of time. Finally, you have planned to provide portable program to the concerned body. Which type of programming language is preferable for the above scenario?", 'answer' => "c", 'explanation' => "High level",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of heuristic search strategy that evaluates nodes by combining g ( n), the cost to reach the node, and h ( n.), the cost to get from the node to the goal: f ( n) = g ( n) + h ( n) Since g( n) gives the path cost from the start node to node n, and h( n) is the estimated cost of the cheapest path from n to the goal, we have f ( n) = estimated cost of the cheapest solution through n ?", 'answer' => "NULL", 'explanation' => "",
                'options' => [
                ]
            ],
            [
                'question_text' => "If input is “a” is for syntax tree, which function is used to create tree?", 'answer' => "d", 'explanation' => "mknode(op, left, right)",
                'options' => [
                ]
            ],
            [
                'question_text' => "Suppose Mr. Negesa might act as Mr. Dereje and send message to Registrar X, the registrar might be lead to believe that message indeed come from Mr. Dereje. What types of attack Mr. Negesa has committed?", 'answer' => "c", 'explanation' => "Masquerade",
                'options' => [
                ]
            ],
            [
                'question_text' => "From the following statement which one is disadvantage of waterfall model?", 'answer' => "c", 'explanation' => "Not suitable for projects where requirements are at a moderate to high risk of changing.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Consider a directed line(->) from the relationship set advisor to both entity sets instructor and student. This indicates _________ cardinality", 'answer' => "a", 'explanation' => "Many to one",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which statement is WRONGLY described about code generation?", 'answer' => "a", 'explanation' => "Code generation can be considered as the start phase of compilation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "____________is a service that allows organizations and individuals to post a website or a web page onto the Internet.", 'answer' => "a", 'explanation' => "Web hosting",
                'options' => [
                ]
            ],
            [
                'question_text' => "In singly linked list, the node contains", 'answer' => "b", 'explanation' => "Data and one pointer (the next node)",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following statement is non-functional requirement?", 'answer' => "b", 'explanation' => "The system respond to user’s request within 2 seconds under normal load.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In object design, what does the contract typically includes?", 'answer' => "c", 'explanation' => "Invariants, preconditions, post conditions.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following OSI layers is NOT correctly matched to its corresponding data Units (PDU)?", 'answer' => "d", 'explanation' => "Network layer ---> Frame.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which data structure follows LIFO principle?", 'answer' => "c", 'explanation' => "Stacks",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of grammar is used to generate all possible patterns of strings in a given formal language?", 'answer' => "c", 'explanation' => "Recursively enumerable",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which tool is used to troubleshoot the network connectivity?", 'answer' => "b", 'explanation' => "Ping",
                'options' => [
                ]
            ],
            [
                'question_text' => "The time complexity for binary search is__________", 'answer' => "d", 'explanation' => "O(log n)",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of access specifier is accessible within the same package or subclasses in a different package?", 'answer' => "d", 'explanation' => "Protected",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the basic goal of Normalization?", 'answer' => "b", 'explanation' => "To reduce redundancy",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which protocol is mostly used for communication between client and server in a web application?", 'answer' => "c", 'explanation' => "HTTP",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following layers is responsible for encryption, translation and compression?", 'answer' => "a", 'explanation' => "Presentation layer",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the extension of JavaScript file?", 'answer' => "b", 'explanation' => ".JS",
                'options' => [
                ]
            ],
            [
                'question_text' => "Why is perception still a challenge for AI—even though systems can recognize faces?", 'answer' => "c", 'explanation' => "Because perception requires common-sense knowledge and robust natural language understanding in open ended worlds.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which service used to translate domain names to ip address?", 'answer' => "d", 'explanation' => "DNS",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of following monitors incoming and outgoing network traffic and decides whether to allow or block specific traffic based on a defined set of security rules?", 'answer' => "d", 'explanation' => "Firewall",
                'options' => [
                ]
            ],
            [
                'question_text' => "Consider attributes ID, CITY and NAME. Which one of this can be considered as a super key?", 'answer' => "d", 'explanation' => "CITY, ID",
                'options' => [
                ]
            ],
            [
                'question_text' => "You want to ensure that a method calculateTax() in class Employee cannot be overridden by any subclass. What declaration achieves this?", 'answer' => "b", 'explanation' => "Final double calculateTax(){…}",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following identifier name is INVALID in C++ programming language?", 'answer' => "a", 'explanation' => "delete",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following UML building block that defines the static part of the model and represents physical and conceptual elements?", 'answer' => "a", 'explanation' => "Structural things",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which scenario is best suited for UDP rather than TCP protocol?", 'answer' => "a", 'explanation' => "Live video streaming",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of transparency in distributed database system distributes a relation into sub relations where each sub relation is defined by a subset of the columns of the original relation?", 'answer' => "d", 'explanation' => "Vertical",
                'options' => [
                ]
            ],
            [
                'question_text' => "In which of the following Learning methods an agent receives feedback in the form of rewards or penalties to maximize cumulative reward?", 'answer' => "b", 'explanation' => "Reinforcement learning",
                'options' => [
                ]
            ],
            [
                'question_text' => "After deploying a new software system, users reports that the system slows during peak hour. Which software quality attribute primarily affected?", 'answer' => "b", 'explanation' => "Performance",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is WRONGLY stated about an importance of security policy?", 'answer' => "d", 'explanation' => "To use the system in a passive way.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is NOT a task of the lexical analyzer?", 'answer' => "a", 'explanation' => "Generating parse trees",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following computer security goal prevents the disclosure of sensitive information to unauthorized users or systems on computer networks?", 'answer' => "a", 'explanation' => "Confidentiality",
                'options' => [
                ]
            ],
            [
                'question_text' => "Assume that you have IPv4 addresses in binary notation 11000001 10000011 00011011 11111111 and you are requested to change into dotted decimal notation. What is the equivalent IP address in decimal dotted notation?", 'answer' => "d", 'explanation' => "193.131.27.255",
                'options' => [
                ]
            ],
            [
                'question_text' => "ou have given that Grammar G1 −({S, A, B}, {a, b}, S, {S → AB, A → a, B → b}). Which one is terminal symbol in the give?", 'answer' => "a", 'explanation' => "a, b",
                'options' => [
                ]
            ],
            [
                'question_text' => "Among the following one is NOT the application of queue in the real world.", 'answer' => "c", 'explanation' => "It is used in Depth First search.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is disadvantage of circuit switching?", 'answer' => "d", 'explanation' => "Limited scalability",
                'options' => [
                ]
            ],
            [
                'question_text' => "A developer stores user login status in both $_SESSION[\'user_id\'] on the server document.cookie = \"logged_in=1\" on the client An attacker tampers with cookies to set logged_in=1 without authenticating. Which statement is the most accurate?", 'answer' => "a", 'explanation' => "The system is vulnerable — cookie-only checks bypass server session validation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The language L = {wwᴿ | w {a, b}*} (even-length palindromes) is:", 'answer' => "b", 'explanation' => "Non-deterministic CFL but not deterministic",
                'options' => [
                ]
            ],
            [
                'question_text' => "______________is one of the candidate keys chosen by the database designer to uniquely identify the entity set.", 'answer' => "d", 'explanation' => "Primary key",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following statement about function overloading is TRUE?", 'answer' => "a", 'explanation' => "Overload function have same name but different parameters/type.",
                'options' => [
                ]
            ],
            [
                'question_text' => "How does an operating system improve efficiency in a multi-user environment?", 'answer' => "c", 'explanation' => "By using time-sharing and process scheduling to allocate CPU time fairly among users and processes.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is not feature of dynamic web page?", 'answer' => "c", 'explanation' => "Contain the same prebuilt content each time the page is loaded.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Why should form <input> elements include an associated <label> with the for attribute?", 'answer' => "d", 'explanation' => "It improves accessibility: screen readers announce the label when the input is focused. Question number 100 Answer: C",
                'options' => [
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
