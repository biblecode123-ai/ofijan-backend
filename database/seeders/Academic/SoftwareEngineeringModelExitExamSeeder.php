<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwareEngineeringModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Software Engineering%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Computer Science%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Computing%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'SE-MODEL-EXIT';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Software Engineering Model Exit Exam',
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

        $examTitle = 'Software Engineering Model Exit Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10085, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Software Engineering Model Exit Exam — complete questions with explanations covering process scheduling, algorithms, UML, OOP, networking, databases, testing, agile, AI, Android development, CSS, HTML, JavaScript, data structures, project management, and software architecture.',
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
                'A process scheduling approach on which decision as to which available process will be executed by the Processor refers to:',
                'C',
                'Short-term scheduling (also called CPU scheduling) is the decision-making process that selects which of the ready, in-memory processes is to be executed by the CPU. It operates on a very short timescale (milliseconds) and is invoked whenever a scheduling event occurs. Long-term scheduling determines which programs are admitted to the system, and medium-term scheduling handles swapping processes in and out of memory.',
                'remember',
                ['Long-term scheduling', 'I/O scheduling', 'Short-term scheduling', 'Medium-term scheduling']
            ),
            $make(
                'Which of the following analysis mechanism defines the input for which the algorithm takes the least time (fastest time to complete)?',
                'A',
                'Best-case analysis defines the input for which the algorithm takes the minimum time or performs the fewest operations. It represents the optimal scenario for the algorithm\'s execution. Worst-case analysis considers the maximum time, and average-case analysis considers the expected time over all possible inputs.',
                'remember',
                ['Best case', 'Average case', 'Standard Case', 'Worst case']
            ),
            $make(
                'Which of the following UML diagram is not used to represent dynamic behavior of an object during analysis?',
                'A',
                'Instance diagrams (also called object diagrams) are structural diagrams that show a snapshot of objects and their relationships at a point in time. They represent static structure, not dynamic behavior. Sequence, collaboration, and activity diagrams are behavioral diagrams that model dynamic aspects such as message flows, interactions, and control flow.',
                'remember',
                ['Instance diagram', 'Sequence diagram.', 'Collaboration diagram', 'Activity diagram']
            ),
            $make(
                'Assume there is Class A which is extended by Class B and Class C Class A is declared as abstract, and also contains an abstract method called welcome; this method takes no parameters, and returns a String. Which of the following definitions of Class B will NOT cause a compiler error based on the above scenario?',
                'A',
                'When a class extends an abstract class, it must either implement all abstract methods or be declared abstract itself. However, if Class B is declared abstract, it does not need to implement the abstract method "welcome". The question asks which definition will NOT cause a compiler error. Option (a) declares Class B as a concrete class but does not implement the abstract method "welcome", which would normally cause an error unless Class B is also abstract. However, since none of the options declare Class B as abstract, the only way to avoid a compiler error is if Class B implements the abstract method. Options (b) and (d) attempt to implement "welcome" but with the wrong signature (it should take no parameters and return String). Option (c) has a typo in the class name ("class 8"). Option (a) provides a different method that is not the abstract method. If Class B is not abstract, the compiler will still complain about the unimplemented abstract method. This question appears to be testing whether you know that a concrete subclass must implement all abstract methods. Since none of the options correctly implement the "welcome" method with the correct signature, all would cause errors. However, based on the answer key from the source document, the intended answer is likely (a), possibly assuming Class B is abstract or that the question has an error. In standard Java, if Class B is concrete, option (a) would cause a compiler error for not implementing "welcome". If Class B is abstract, all options would compile. The safest interpretation based on typical exam logic is that the question expects you to identify that option (a) at least does not have a syntax error in the method declaration itself.',
                'apply',
                [
                    'public class Class B extends Class A { public String whatObjectAml() { return "I am a class B object"; } }',
                    'public class Class B extends Class A { public void welcome(String str) { } }',
                    'public class Class B extends Class A { public String whatObjectAml() { return "I am a class 8 object"; } }',
                    'public class Class B extends Class A { public void welcome(String str) { } }',
                ]
            ),
            $make(
                'Which of the following is not type of Ensemble learning?',
                'A',
                'Lasso (Least Absolute Shrinkage and Selection Operator) is a regularization technique used in regression to prevent overfitting, not an ensemble learning method. Boosting, Bagging, and Random Forest are all ensemble learning techniques that combine multiple models to improve prediction performance.',
                'remember',
                ['Lasso', 'Boosting', 'Bagging', 'Random forest']
            ),
            $make(
                'A technique for generating plans with conditionals and loops are almost identical to those for generating programs from logical specifications is called',
                'A',
                'Automatic programming refers to the generation of programs from high-level specifications. Generating plans with conditionals and loops follows techniques similar to those used for generating programs from logical specifications.',
                'remember',
                ['Automatic programming', 'Automatic learning', 'Automatic monitoring', 'Automatic recursive']
            ),
            $make(
                'The CSS property used to specify the transparency of an element is?',
                'B',
                'The CSS opacity property specifies the opacity (transparency) of an element. Values range from 0.0 (fully transparent) to 1.0 (fully opaque). There is no CSS property called "transparency" or "alpha" (alpha is a value used in rgba() color functions).',
                'remember',
                ['Transparency', 'Opacity', 'Background', 'Alpha']
            ),
            $make(
                'Which of the following describes the functionalities of application layer?',
                'D',
                'The application layer provides process-to-process communication between applications running on different hosts. Encapsulation of frames is a data link layer function, encapsulation of packets is a network layer function, and mechanical/electrical/physical connectivity is a physical layer function.',
                'remember',
                ['It deals encapsulation of frames', 'It deals encapsulation of packets', 'It deals mechanical, electrical and physical connectivity', 'It is process to process interaction']
            ),
            $make(
                'Which function is used to serialize an object into a JSON string in Javascript?',
                'C',
                'JSON.stringify() converts a JavaScript object or value to a JSON string. JSON.parse() does the reverse (parses a JSON string into a JavaScript object). parseJson() and toJson() are not standard JavaScript functions.',
                'remember',
                ['parseJson()', 'toJson()', 'stringify()', 'parse()']
            ),
            $make(
                'A TCP/IP port number used by SSH is?',
                'B',
                'Secure Shell (SSH) uses port 22 by default. Port 20 and 21 are used by FTP, and port 23 is used by Telnet.',
                'remember',
                ['20', '22', '23', '21']
            ),
            $make(
                'Given the following fragment of code, how many tests are required for 100% decision coverage? if width > length. then biggest_dimension = width if height > width then biggest_dimension = height end_if else biggest_dimension = length if height > length then biggest_dimension = height end_if end_if',
                'C',
                'To achieve 100% decision coverage, each decision (if condition) must evaluate to both true and false. There are two independent if statements (the first if-else and the nested if inside the else branch). The first if-else requires 2 tests (one where width > length is true, one where it is false). The nested if inside the else branch requires 2 tests (one where height > length is true, one where it is false). However, the nested if inside the then branch also requires coverage if it exists. In the code as written, there is an if inside the then branch (if height > width) and an if inside the else branch (if height > length). Each of these requires 2 tests (true and false), but they can be combined with the first decision\'s tests. The minimum number of tests to cover all four decision outcomes is 4: (1) width > length true and height > width true, (2) width > length true and height > width false, (3) width > length false and height > length true, (4) width > length false and height > length false.',
                'apply',
                ['2', '6', '4', '3']
            ),
            $make(
                'Which of the following is true regarding the referential triggered action ON UPDATE CASCADE',
                'B',
                'ON UPDATE CASCADE specifies that when a referenced primary key value is updated, the foreign key values in referencing tuples are automatically updated to match the new primary key value. This maintains referential integrity.',
                'understand',
                [
                    'sets the referencing primary key to NULL',
                    'change the value of the referencing foreign key attribute to the updated primary key value for all the referencing tuples',
                    'sets the referencing primary key of the base table to default value',
                    'deletes all tuples of the referencing table',
                ]
            ),
            $make(
                'Which file system can be used to change certain kernel parameters at runtime using sysctl command?',
                'C',
                'The sysctl command reads and writes kernel parameters through the /proc/sys filesystem (procfs). Procfs is a pseudo-filesystem that provides an interface to kernel data structures at runtime. Sysfs is used for device and driver information, not kernel parameter tuning.',
                'remember',
                ['Ext4', 'Sysfs', 'Procfs']
            ),
            $make(
                'A software tool, such as a design editor or a program debugger, that developers and other software stakeholders use to support an activity in the software development process is',
                'A',
                'CASE (Computer-Aided Software Engineering) tools are software applications that support software development activities such as design, coding, testing, and debugging. CMMI and CMM are process improvement frameworks, and BPMN is a modeling notation.',
                'remember',
                ['CASE tools', 'CMMI', 'CMM', 'BPMN']
            ),
            $make(
                'Which of the following statements designates part of the process of how a switch resolves to forward a frame destined for a recognized unicast MAC address?',
                'A',
                'When a switch receives a frame, it examines the destination MAC address and looks it up in its MAC address table (also called bridging table or CAM table) to determine which port to forward the frame to. This is the core forwarding decision.',
                'understand',
                [
                    'It matches the unicast destination address to the bridging, or MAC address, table.',
                    'It matches the unicast source address to the bridging, or MAC address, table.',
                    'It matches the frame\'s incoming interface to the source MAC entry in the MAC address table.',
                    'It matches the destination IP address to the destination MAC address.',
                ]
            ),
            $make(
                'Which of the following is a unique IPV4 address?',
                'C',
                'A unique IPv4 address must be a valid host address that is not a network address or broadcast address. Option (a) 172.17.17.17/26: The network address for this subnet depends on the subnet mask, but this could be a host address. Option (b) 172.16.30.0/16: The last octet is 0, which in a /16 network is the network address (not a host). Option (c) 172.16.25.250/16: This is a valid host address within the 172.16.0.0/16 network. Option (d) 172.43.17.1/16: This is outside the private range but still a valid unique address. However, option (c) is the clearest valid host address within the private range.',
                'apply',
                ['172.17.17.17/26', '172.16.30.0/16', '172.16.25.250/16', '172.43.17.1/16']
            ),
            $make(
                'Which one of the following is not correct?',
                'C',
                'HTML form elements (input, select, textarea, etc.) are designed for collecting user input, not for displaying output. Output is typically displayed using other HTML elements like <p>, <div>, or <output>.',
                'understand',
                [
                    'HTML form element can be of different types',
                    'HTML form elements are used for taking user input',
                    'HTML form elements are used for displaying outputs',
                    'HTML form elements are defined inside <form> tag',
                ]
            ),
            $make(
                'One of the following statements addresses the characteristics of functional organization structure?',
                'B',
                'In a functional organization, the project manager has little or no formal authority. Resources are controlled by functional managers, and the project manager must negotiate for resources. The functional manager controls the budget.',
                'remember',
                [
                    'Low to moderate project manager authority, low to moderate resource availability, and a full-time project manager\'s role',
                    'Little or no project manager authority, little or no resource availability, and the functional manager control the project budget',
                    'High to almost total project manager authority, high to almost total resource availability, and full-time project management administrative staff',
                ]
            ),
            $make(
                'What will be the output of the following program class increment { public static void main(String args[]) { int a=4; System.out.print(++a*5); } }',
                'D',
                'The pre-increment operator ++a increments a from 4 to 5, then returns the new value. So the expression becomes 5 * 5 = 25.',
                'apply',
                ['5', '20', '24', '25']
            ),
            $make(
                'In a quad-tree each non-leaf node has exactly children.',
                'C',
                'A quadtree is a tree data structure in which each internal (non-leaf) node has exactly four children. This is by definition of a quadtree.',
                'remember',
                ['2', '1', '4', '3']
            ),
            $make(
                'Which of the following mostly used by software project quality evaluators to using the approach of plan, check and act?',
                'C',
                'Six Sigma uses the DMAIC (Define, Measure, Analyze, Improve, Control) methodology, which embodies the plan-check-act cycle. It is a data-driven approach to quality improvement widely used by quality evaluators.',
                'remember',
                ['IEEE', 'Capability maturity model', 'Six sigma', 'ISO model']
            ),
            $make(
                'The result of the following program after running will be: class PrintResult { public static void main(String args[]) { int arr[] = {3, 4, 5, 6, 7}; for (int i = 0; i < arr.length - 2; ++i) System.out.println(arr[i] + " "); } }',
                'A',
                'arr.length is 5. arr.length - 2 is 3. The loop runs for i = 0, 1, 2. It prints arr[0], arr[1], arr[2], which are 3, 4, 5.',
                'apply',
                ['3 4 5', '3 4 5 6', '3 4', '3 4 5 6 7']
            ),
            $make(
                'An Artificial Intelligence system is composed of:',
                'A',
                'An AI system consists of an agent that perceives its environment through sensors and acts upon it through effectors. This agent-environment interaction is the fundamental model of AI systems.',
                'remember',
                ['Agent and Environment', 'Data and Information', 'Device and Network', 'Technology and Evolution']
            ),
            $make(
                'Which of the following is true regarding integration testing?',
                'C',
                'Integration testing focuses on verifying that different software modules or components work correctly when combined. It tests the interfaces and interactions between integrated units. Unit testing tests individual components in isolation.',
                'understand',
                [
                    'It uses test data that simulates ideal scenarios.',
                    'It emphases on testing individual software components in isolation.',
                    'It proves the functioning of different software components when integrated together.',
                    'It is only performed after system testing is completed.',
                ]
            ),
            $make(
                'Which of the following describes the leading agile development method?',
                'D',
                'Scrum is the most widely used agile development framework. While Extreme Programming (XP) is also agile, Scrum is generally considered the leading agile method in terms of adoption and popularity. A Sprint is a time-boxed iteration within Scrum, not a method itself.',
                'remember',
                ['Sprint', 'Six sigma', 'Extreme programming', 'Scrum']
            ),
            $make(
                'Which access modifier is suitable if you want your instance variables to be accessible from both the methods of the class and the descendant classes?',
                'D',
                'The protected access modifier allows access from within the same class, from subclasses (descendant classes), and from other classes in the same package. Private restricts access to the same class only. Public allows access from anywhere.',
                'remember',
                ['Private', 'Inherited', 'Public', 'Protected']
            ),
            $make(
                'Which of the following is not a data link layer technology?',
                'A',
                'OSPF (Open Shortest Path First) is a network layer (Layer 3) routing protocol. VLAN (Virtual LAN), PPP (Point-to-Point Protocol), and Frame Relay are all data link layer (Layer 2) technologies.',
                'remember',
                ['OSPF', 'VLAN', 'PPP', 'Frame-relay']
            ),
            $make(
                'The purpose of <iostream> header file in C++ program is:',
                'C',
                'The <iostream> header includes the standard input/output stream objects such as cin, cout, cerr, and clog. It enables basic input and output operations in C++ programs.',
                'remember',
                ['Makes the code secure', 'to make the code readable', 'to provide input/output functionality', 'to create file streams']
            ),
            $make(
                'What of the following describes informed search algorithms?',
                'B',
                'Informed search algorithms use heuristic functions to guide the search. A heuristic is admissible if it never overestimates the cost to reach the goal. Admissibility is a key property of heuristics used in informed search algorithms like A*. Completeness and optimality depend on the specific algorithm and conditions.',
                'remember',
                ['They are optimal', 'They are admissible', 'They are consistent', 'They are complete']
            ),
            $make(
                'Which one is not an architectural style?',
                'C',
                'UML (Unified Modeling Language) is a modeling notation used to visualize, specify, construct, and document software systems. It is not an architectural style. MVC (Model-View-Controller), Client-Server, and OSI Layer are all architectural styles or patterns.',
                'remember',
                ['MVC', 'Client server', 'UML', 'OSI layer']
            ),
            $make(
                'As a software tester, which testing principle can save time and cost of testing?',
                'B',
                'The earlier a defect is found, the cheaper it is to fix. Testing early in the development process (shift-left testing) saves significant time and cost compared to finding and fixing defects later in the lifecycle.',
                'understand',
                [
                    'Exhaustive testing is not possible',
                    'Testing early development process saves time and cost',
                    'Prioritize testing based on risk and criticality',
                    'Testing the entire development process affect time and cost',
                ]
            ),
            $make(
                'Which of the following specifies divergence between Dijkstra\'s Algorithm (DA) and Uniform Cost Search (UCS) algorithms?',
                'D',
                'Dijkstra\'s algorithm discovers and processes nodes as they are reached, while Uniform Cost Search (UCS) is essentially Dijkstra\'s algorithm applied to a search tree, where nodes are collected in a priority queue and expanded based on path cost. The key difference is in the implementation approach and the structure of the search space.',
                'understand',
                [
                    'DA is optimal, but not UCS',
                    'UCS finds the optimal solution while DA',
                    'DA first collects them into a Queue but UCS discover them as they come',
                    'DA discovers nodes as they come while UCS first collects them in a Queue',
                ]
            ),
            $make(
                'In software testing, a term which relates the genuine imperfect segments to the absolute number of segments anticipated as faulty known as:',
                'A',
                'F-measure (F1 score) is the harmonic mean of precision and recall. It relates the genuine imperfect segments (true positives) to the total number of segments anticipated as faulty (true positives + false positives + false negatives). It provides a balanced measure of a test\'s accuracy.',
                'remember',
                ['F-measure', 'Recall', 'Accuracy', 'Precision']
            ),
            $make(
                'Which of the following is not true about binary tree?',
                'D',
                'This statement is false. A binary tree can have nodes with zero, one, or two children. Requiring every node to have zero children would mean the tree has only one node, which is not the definition of a binary tree.',
                'understand',
                [
                    'Empty tree is also a valid binary tree',
                    'We can visualize a binary tree as consisting of a root and two disjoint binary trees',
                    'A tree is called binary tree if each node has zero child, one child or two children',
                    'A tree is called binary tree if and only if each node has zero child',
                ]
            ),
            $make(
                'What will happen if there is no break statement next to case labels in switch statement?',
                'A',
                'Without a break statement, control falls through to subsequent case labels. This means that after a matching case is executed, all following cases (including default) will also be executed until a break is encountered or the switch ends. This is called "fall-through."',
                'understand',
                ['All non-matching case labels will be executed', 'The program generates exception', 'The default block will be executed', 'The program will halt']
            ),
            $make(
                'Security estimation is an essential component of process.',
                'D',
                'Security estimation is an essential part of risk management. Risk management involves identifying, assessing, and mitigating risks, including security risks. Security estimation helps quantify potential losses and the effectiveness of countermeasures.',
                'remember',
                ['Software design', 'Software development', 'SRS design', 'Risk management']
            ),
            $make(
                'Which of the following is one of the indirect applications of queues?',
                'C',
                'Queues are used as auxiliary data structures in many algorithms (e.g., breadth-first search, tree traversal). This is an indirect application. Direct applications include job scheduling (print queues), simulation of real-world queues, and multiprogramming.',
                'remember',
                [
                    'Multiprogramming',
                    'Operating systems schedule jobs (with equal priority) in the order of arrival (e.g., a print queue).',
                    'Auxiliary data structure for algorithms',
                    'Simulation of real-world queues such as lines at a ticket counter or any other first-come first-served scenario requires a queue.',
                ]
            ),
            $make(
                'Which development model helps to cope up with software requirement change to reduce the cost of rework?',
                'C',
                'The Spiral model is explicitly designed to accommodate changing requirements through iterative development and risk analysis. Each iteration includes risk assessment, allowing changes to be incorporated with reduced cost of rework compared to linear models.',
                'understand',
                ['staged delivery', 'prototyping', 'Spiral model', 'Software Version control']
            ),
            $make(
                'A temporary endeavor undertaken to create a unique product, service, or result is known as:',
                'C',
                'A project is defined as a temporary endeavor undertaken to create a unique product, service, or result. Programs are groups of related projects, and portfolios are collections of projects and programs.',
                'remember',
                ['Program', 'Portfolio', 'Project', 'Process']
            ),
            $make(
                'Select the one different from others',
                'A',
                'Requirement validation, requirement elicitation, and requirement analysis are all part of the requirements engineering process. System design is a later phase that follows requirements engineering.',
                'remember',
                ['System design', 'Requirement validation', 'Requirement elicitation', 'Requirement analysis']
            ),
            $make(
                'One of the following is model optimization technique:',
                'A',
                'Gradient descent is an optimization algorithm used to minimize a loss function by iteratively adjusting model parameters. Bagging and gradient boosting are ensemble methods, and Lasso is a regularization technique.',
                'remember',
                ['Gradient descent', 'Bagging', 'Lasso', 'Gradient boosting']
            ),
            $make(
                'The keyword used in the SELECT clause to eliminate duplicate tuples from the result of an SQL query is',
                'DISTINCT',
                'The DISTINCT keyword is used in the SELECT clause to eliminate duplicate rows from the result set. UNIQUE is a constraint used in table definitions, not in SELECT queries.',
                'remember',
                ['UNIQUE', 'DISTINCT']
            ),
            $make(
                'The ultimate purpose of inheritance in OOP is:',
                'B',
                'Inheritance allows a class to inherit attributes and methods from a parent class, enabling code reusability. Data protection is encapsulation, and multiple forms for methods is polymorphism.',
                'understand',
                ['Data protection', 'Code reusability', 'Resources saving', 'Providing multiple forms for methods']
            ),
            $make(
                'The base class from which all classes in Java are inherited?',
                'C',
                'java.lang.Object is the root class of the Java class hierarchy. Every class in Java implicitly extends Object if it does not explicitly extend another class.',
                'remember',
                ['java.lang.class', 'java.class.inherited', 'java.lang.Object', 'java.class.object']
            ),
            $make(
                'Which one is not among the layouts available in android?',
                'A',
                'CardLayout is a layout manager in Java Swing/AWT, not Android. Android provides LinearLayout, RelativeLayout, FrameLayout, ConstraintLayout, and others.',
                'remember',
                ['Card Layout', 'Linear Layout', 'Relative Layout', 'Frame Layout']
            ),
            $make(
                'Which CSS element is used to make rounded borders around elements?',
                'C',
                'The CSS border-radius property is used to create rounded corners on elements. It specifies the radius of the element\'s corners.',
                'remember',
                ['border-circle', 'border-rounded', 'border-radius', 'border-corner']
            ),
            $make(
                'A technique that allows large numbers of ideas to be classified into groups for review and analysis',
                'A',
                'Affinity diagrams (also called KJ diagrams) are used to organize large numbers of ideas, opinions, or issues into natural groups for review and analysis. They help identify themes and relationships.',
                'remember',
                ['Affinity Diagrams', 'Activity-on-Node', 'Activity List', 'Adaptive Life Cycle']
            ),
            $make(
                'Which of the following refers to unauthorized disclosure of information?',
                'B',
                'Confidentiality refers to ensuring that information is not disclosed to unauthorized individuals, processes, or devices. Integrity refers to protection from unauthorized modification.',
                'remember',
                ['Integrity', 'Confidentiality', 'Authentication', 'Authorization']
            ),
            $make(
                'Which of the following is not the contribution of the big data analysis',
                'A',
                'Big data analytics contributes to gaining competitive advantage, coping with volatile markets, and satisfying customer needs. Introducing a new culture of data usage is a broader organizational change, not a direct contribution of big data analysis itself.',
                'understand',
                ['To introduce new culture of data usage', 'To gain competitive advantage', 'To cope up with volatile market', 'To satisfy customer need']
            ),
            $make(
                'The correct structure of the for loop statement is:',
                'D',
                'The standard for loop syntax in C, C++, Java, and JavaScript is: for(initialization; condition; increment/decrement) { body }.',
                'remember',
                ['for(initialization, condition, increment/decrement', 'for(initialization; condition)', 'for(increment/decrement; initialization; condition)', 'for(initialization; condition; increment/decrement)']
            ),
            $make(
                'Introducing new requirement at the later phase of the project is not recommended due to?',
                'A',
                'The cost of accommodating a requirement change increases significantly the later it is introduced in the project lifecycle. This is a fundamental principle of software engineering economics.',
                'understand',
                ['Cost of change', 'coding complexity', 'analysis complexity', 'requirement complexity']
            ),
            $make(
                'Being a software tester you want to verify the integration of the message between different processes communication using',
                'D',
                'Digital signatures verify the authenticity and integrity of messages between communicating processes. They ensure that the message was sent by the claimed sender and has not been altered in transit.',
                'apply',
                ['Network authorization', 'Decryption algorithm', 'Message Digest', 'Digital Signature']
            ),
            $make(
                'Fundamental program structure consists of the following core components except',
                'A',
                'Fundamental program structure consists of sequence, selection (decision), and iteration (looping). These are the core control structures. "Back end component" is not a fundamental program structure concept.',
                'remember',
                ['back end component']
            ),
            $make(
                'Assume you have the following hash table, implemented using linear probing. The hash function you are using is the identity function, f(x) = x. In which order could the elements have been added to the hash table? There are several correct answers, and you should give all of them. Assume that the hash table has never been resized, and no elements have been deleted yet.',
                'D',
                'Without the actual hash table state (the positions of elements after insertion), it is impossible to determine definitively which insertion orders are valid. The question states there are several correct answers. With linear probing and identity hash function, the final positions depend on the insertion order and collisions. Without the table contents, all listed orders could potentially produce a valid final table state. The question likely provides a diagram of the hash table that is not available in the text.',
                'apply',
                ['12, 14, 3, 9, 4, 18, 21', '9, 14, 4, 18, 12, 3, 21', '12, 9, 18, 3, 14, 21, 4', '12, 3, 14, 18, 4, 9, 21']
            ),
            $make(
                'If your software system can continue in spite of unexpected problems from internal and external environment, we say your system has good:',
                'B',
                'Robustness is the ability of a system to continue functioning correctly in the presence of invalid inputs or stressful environmental conditions. It is the capacity to withstand unexpected problems.',
                'understand',
                ['Integrity', 'Robustness', 'Maintainability', 'Reliability']
            ),
            $make(
                'What does velocity in big data refer to?',
                'B',
                'In the context of big data\'s "three V\'s" (Volume, Velocity, Variety), velocity refers to the speed at which data is generated, collected, and processed. It often specifically refers to the rate of data ingestion and the need for real-time or near-real-time processing.',
                'remember',
                ['Speed of storage consumption', 'Speed of data ingestion', 'Speed of input data generation', 'Speed of data processing and storing']
            ),
            $make(
                'Which of the following android component displays the part of an activity on screen?',
                'D',
                'A Fragment represents a portion of a user interface within an Activity. It can be thought of as a modular section of an activity\'s UI. Views are the basic UI building blocks, Intents are messaging objects, and the Manifest declares app components.',
                'remember',
                ['Manifest', 'Intent', 'View', 'Fragment']
            ),
            $make(
                'Assume that you are assigned to design a dormitory management database. A dormitory is located on some building and has attributes specified as DORM (DormID, floornumber) and DormID is a primary key. Based on university\'s rule, six students can be assigned to one dorm. Students can be tracked with attributes STUDENT (IdNo, Name, Department) and IdNo is primary key. Referring to this scenario, if there is a rule that says every DORM must have at least one student, which of the following is true?',
                'A',
                'If every DORM must have at least one student, then every DORM entity must participate in the relationship with STUDENT. This means STUDENT has total participation (every student must be assigned to a dorm? Wait—the rule is that every DORM must have at least one student, meaning every dorm must participate. The entity that must participate totally is DORM? No—if every DORM must have at least one student, then in the relationship between DORM and STUDENT, the DORM side has total participation (every dorm participates). However, the options refer to STUDENT. If every dorm must have at least one student, that means for every dorm, there exists at least one student in that dorm. This does not necessarily mean every student must be in a dorm (students could exist without a dorm assignment? The rule says "six students can be assigned to one dorm" and "every DORM must have at least one student." The question asks which is true. If the rule is that every dorm must have at least one student, then DORM has total participation in the relationship (every dorm participates). But the options say STUDENT has total participation. This would be true if every student must be assigned to a dorm. The wording is ambiguous. Based on standard database modeling, if every dorm must have at least one student, then the DORM entity has total participation. But if the rule implies that students cannot exist without a dorm, then STUDENT has total participation. The given answer options suggest (a) STUDENT has total participation, but (d) DORM has existence dependency could also be argued. The intended answer is likely (a) based on the assumption that every student must be assigned to a dorm.',
                'apply',
                ['STUDENT has a total participation', 'STUDENT has existence dependency', 'DORM has partial participation', 'DORM has existence dependency']
            ),
            $make(
                'A program that initializes all aspects of the system, from CPU registers to device controllers and the contents of main memory, and then starts the operating system known as:',
                'A',
                'The bootstrap program (also called bootstrap loader) is the initial set of instructions executed when a computer is powered on. It initializes system components and loads the operating system. BIOS is firmware that performs hardware initialization, and the bootloader loads the OS.',
                'remember',
                ['Bootstrap', 'Cache memory', 'Bootloader', 'BIOS']
            ),
            $make(
                'Method overriding is a characteristic of which OOP principle?',
                'D',
                'Method overriding is a key mechanism for achieving runtime polymorphism in OOP. It allows a subclass to provide a specific implementation of a method already defined in its superclass.',
                'understand',
                ['Abstraction', 'Inheritance', 'Encapsulation', 'Polymorphism']
            ),
            $make(
                'A tool that is used to check the quality of software to ensure that it meets some minimum coding standards.',
                'A',
                'A code auditor (or static analysis tool) examines source code to check compliance with coding standards, identify potential bugs, and assess quality metrics. Documenters generate documentation, and debuggers help find runtime errors.',
                'remember',
                ['Code Auditor', 'Documenter', 'Test Data Generator', 'Interactive Debuggers']
            ),
            $make(
                'A system software that resides in main memory is',
                'B',
                'The loader is the part of the operating system that loads programs into main memory and prepares them for execution. It resides in main memory during program loading. Compilers and linkers are typically not resident in main memory during program execution.',
                'remember',
                ['Compiler', 'Loader', 'Executor', 'Linker']
            ),
            $make(
                'Which object-oriented principle allows the creation of several methods with the same name that differ from each other by the type of input and output?',
                'D',
                'Method overloading (a form of compile-time polymorphism) allows multiple methods with the same name but different parameter lists. This is part of the polymorphism principle.',
                'understand',
                ['Overriding', 'Inheritance', 'Encapsulation', 'Polymorphism']
            ),
            $make(
                'Which one is not the criteria for selecting best programming language for your problem:',
                'B',
                'Platform dependency is generally considered a disadvantage, not a criterion for selecting a programming language. Portability, modularity, and code efficiency are positive criteria.',
                'understand',
                ['Modularity', 'Platform dependency', 'Portability', 'Code efficiency']
            ),
            $make(
                'Which of the following virtual machines is used by the Android operating system?',
                'C',
                'Android originally used the Dalvik virtual machine to execute applications. It was later replaced by the Android Runtime (ART). CLR is used by .NET, JVM by Java, and Docker is a containerization platform.',
                'remember',
                ['CLR', 'Docker', 'Dalvik virtual machine', 'JVM']
            ),
            $make(
                'Which of the following is the first callback method that is invoked by the system during an activity life-cycle?',
                'B',
                'onCreate() is the first callback method invoked when an activity is created. It is where initialization occurs. onStart() is called next, followed by onResume(). onRestart() is called when an activity is restarted after being stopped.',
                'remember',
                ['onRestart() method', 'onCreate() method', 'onClick() method', 'onStart() method']
            ),
            $make(
                'APK stands for:',
                'B',
                'APK stands for Android Package Kit (or Android Package). It is the file format used to distribute and install applications on the Android operating system.',
                'remember',
                ['Android Phone Kit', 'Android Package Kit', 'Android Page Kit', 'Android Platform Kit']
            ),
            $make(
                'Which principle states that 80% of the problems can be fixed with 20% of the entire effort?',
                'Pareto Principle (80/20 rule)',
                'The Pareto Principle (also known as the 80/20 rule) states that roughly 80% of effects come from 20% of causes. In quality management, it suggests that 80% of problems can be resolved by addressing 20% of the root causes.',
                'remember',
                ['Pairwise principle', 'Pareto Principle (80/20 rule)']
            ),
            $make(
                'Select the one that is not correct related to generalization in system modeling.',
                'B',
                'In generalization, higher-level classes (superclasses) are more general, and lower-level classes (subclasses) are more specific, adding their own attributes and operations. Option (b) reverses this relationship, making it incorrect.',
                'understand',
                [
                    'In generalization, the attributes and operations associated with higher-level classes are also associated with the lower-level classes',
                    'The higher-level classes are more specific than the lower-level classes by adding specific attributes and operations',
                    'facilitate easy modification of data',
                    'common information will be maintained in one place',
                ]
            ),
            $make(
                'Action attribute in HTML forms specifies',
                'D',
                'The action attribute in an HTML form specifies the URL (server endpoint) where the form data will be submitted for processing. The method attribute specifies the HTTP method (GET or POST).',
                'remember',
                ['The auto completion of form', 'Which HTTP method is used', 'Which action is going on', 'Where to submit form']
            ),
            $make(
                'Which of the following indicates the assurance that a product, service, or result meets the needs of the customer and other identified stakeholders?',
                'C',
                'Validation ensures that the product meets the customer\'s actual needs and requirements ("Are we building the right product?"). Verification ensures that the product meets its specifications ("Are we building the product right?").',
                'understand',
                ['Variance', 'SWOT Analysis', 'Validation', 'Verification']
            ),
            $make(
                'In a relation design, primary key is a critical constraint that should be considered. It should be defined:',
                'B',
                'A primary key constraint implies NOT NULL and UNIQUE. The primary key cannot contain NULL values, as it must uniquely identify each tuple.',
                'remember',
                ['Non editable', 'NOT NULL', 'Within limited value']
            ),
            $make(
                'Adding additional header information as data moved from the application layer to down refers to:',
                'Encapsulation',
                'As data moves down the protocol stack (from application layer to physical layer), each layer adds its own header information. This process is called encapsulation. De-capsulation is the reverse process.',
                'remember',
                ['De-capsulation', 'Encapsulation']
            ),
            $make(
                'The incredible change in business and society as emerging economies develop and new technologies become available mainly:',
                'B',
                'Changes in business and society, driven by emerging economies and new technologies, create new requirements and demands for software systems. This leads to the need for new software architectures that can accommodate these changes.',
                'understand',
                [
                    'Makes obsolete the already existing software systems',
                    'Leads to demand for new software architecture',
                    'Requires new testing on the existing software systems',
                    'Leads to Privacy and security breaches',
                ]
            ),
            $make(
                'A software work product which is associated with the test execution process group is known as:',
                'A',
                'Test reports are work products generated during test execution that document the results of testing activities. Test cases are inputs to test execution, and requirements and code are inputs from other process groups.',
                'remember',
                ['Test Reports', 'Requirements', 'Test Cases', 'Code']
            ),
            $make(
                'One of the following statements is inappropriate about Artificial Intelligence?',
                'A',
                'This statement is incorrect. An agent perceives its environment through sensors, not effectors. Effectors are used to act upon the environment. The other statements are appropriate: AI can be preprogrammed, is multidisciplinary, and involves learning.',
                'understand',
                [
                    'An agent perceives its environment through effectors.',
                    'It is a preprogrammed system,',
                    'AI is a multidisciplinary field of study.',
                    'Ability to learn from the environment',
                ]
            ),
            $make(
                'Which of the following concept describes bootstrapping?',
                'B',
                'Bootstrapping in compiler design refers to the process of writing a compiler for a language in the language itself. This is a self-hosting compiler.',
                'remember',
                ['A language interpret other language program', 'A language compile itself', 'A language compiling other language program', 'All of the above']
            ),
            $make(
                'Identify the one that does not affect architectural decision',
                'C',
                'The way data is stored is typically a design decision that follows from architectural decisions, not a factor that influences the architectural decision itself. Architectural style, application type, and performance requirements are all key drivers of architectural decisions.',
                'understand',
                ['Architectural style to be used', 'Type of the application to be developed', 'The way the data is stored', 'Expected performance of the system']
            ),
            $make(
                'You fit a model too closely to the particularities of the training set and obtain a model that works well on the training set but works poorly on a new data. This scenario is known as:',
                'A',
                'Overfitting occurs when a model learns the training data too well, including its noise and random fluctuations, but fails to generalize to new, unseen data. This results in high training accuracy but poor test accuracy.',
                'understand',
                ['over fitting', 'sweet spot', 'under performing', 'under fitting']
            ),
            $make(
                'For the software architecture to be easily understood by other design experts for later maintenance and scalability, there should be',
                'B',
                'Using a standard architectural notation (such as UML) with clear semantic descriptions makes the architecture understandable to other experts, facilitating maintenance and scalability.',
                'understand',
                [
                    'Architectural optimization techniques',
                    'Architectural notation and semantic description',
                    'Architectural refactoring',
                    'Architectural reverse engineering',
                ]
            ),
            $make(
                'A modification of the free-list approach is to store the addresses of n free blocks in the first free block.',
                'A',
                'The grouping technique stores the addresses of n free blocks in the first free block, which is a modification of the linked-list approach to free space management.',
                'remember',
                ['Grouping', 'Counting', 'Linked-list', 'Deadlock']
            ),
            $make(
                'If performance is the critical requirement of your architecture, which architectural approach you apply while architecting your system?',
                'C',
                'Localizing critical operations reduces communication overhead and latency, improving performance. Increasing component communication or distributing operations across a network would add overhead and reduce performance.',
                'apply',
                ['Increase number of component communication', 'Increase number of components', 'Localize critical operations', 'Distribute operations across network']
            ),
            $make(
                'What is the time complexity of below function? Public void function (int n) { for (int i = 0; i<n; i++) for(int j=i; j<i*i; j++) if(j % i == 0) { for (int k = 0;k < j; k++) print(" * "); } }',
                'C',
                'The outer loop runs n times. The middle loop runs from i to i*i, which is approximately i² iterations. The if condition (j % i == 0) is true for about i values of j in each middle loop iteration. The innermost loop runs up to j times, which is on the order of i². Combining these: n * i² * i * i² = n * n² * n * n² = O(n5).',
                'apply',
                ['O(n7)', 'O(n2)', 'O(n5)', 'O(nlogn)']
            ),
            $make(
                'Database approach supports different user groups who might have different interest in different parts of the database. This characteristic of data base describes:',
                'C',
                'The database approach supports multiple views, allowing different user groups to see different portions of the database according to their needs and access privileges. This is a key advantage of database systems.',
                'remember',
                ['Parallel transaction', 'Multiple users', 'Multiple views', 'Concurrent transaction']
            ),
            $make(
                'To reduce the dispute that might arise between the customer and contractor, each requirement should be documented and later checked during product delivery whether each documented requirements are fully implemented or not. What type of requirement validation is this?',
                'B',
                'Verifiability ensures that each requirement is stated in such a way that it can be verified or tested to determine whether the delivered product meets it. This reduces disputes by providing objective criteria for acceptance.',
                'understand',
                ['Realism check', 'Verifiability', 'Completeness check', 'Validity check']
            ),
            $make(
                'Select the correct statement that describes local search algorithms (LSA):',
                'A',
                'Local search algorithms are heuristic methods that explore the neighborhood of a current solution. Their performance depends significantly on the initial solution and how the neighborhood is defined. They do not guarantee global optimality and are not limited to convex problems.',
                'understand',
                [
                    'The quality of the solution found by LSA depends heavily on the starting point and the choice of the neighborhood function',
                    'LSA are typically used for solving convex optimization problems.',
                    'The time complexity of LSA is independent of the size of the problem.',
                    'LSA always guarantee to find the globally optimal solution.',
                ]
            ),
            $make(
                'One of the following is not purpose of software testing?',
                'A',
                'Software testing purposes include finding defects, verifying requirements, and providing confidence in quality. "Improving product acceptance" is a goal of quality assurance and marketing, not a direct purpose of testing itself. (Note: The question is incomplete, as only one option is shown. Based on common knowledge, the other options would typically be things like "finding defects," "verifying requirements," etc.)',
                'understand',
                ['Improving product acceptance']
            ),
            $make(
                'Which of the following statements is false when a packet is being compared to an access list?',
                'B',
                'This statement is false. Once a packet matches a condition on a line of an access list, the comparison stops and the action specified on that line is taken. The packet is not compared with subsequent lines. There is an implicit deny at the end of access lists.',
                'understand',
                [
                    'It\'s always compared with each line of the access list in sequential order.',
                    'Until all lines have been analyzed, the comparison is not over.',
                    'There is an implicit "deny" at the end of each access list',
                    'Once the packet matches the condition on a line of the access list, the packet is',
                ]
            ),
            $make(
                'You have received an e-mail which is unsolicited and commercially known as?',
                'B',
                'Unsolicited commercial email is commonly known as spam. WanaCry is a ransomware, adware is software that displays unwanted advertisements, and trash is a general term for deleted items.',
                'remember',
                ['Wana Cry', 'Spam', 'Trash', 'Adware']
            ),
            $make(
                'For which of the following Android is mainly developed?',
                'B',
                'Android is primarily designed for mobile devices such as smartphones and tablets. While it has been adapted for other platforms (TVs, cars, wearables), its main focus is mobile devices.',
                'remember',
                ['Servers', 'Mobile devices', 'Laptops', 'Desktops']
            ),
            $make(
                'Which activity is not related to data preprocessing?',
                'C',
                'Data preprocessing includes data cleaning, data transformation, data integration, and data reduction. Data optimization is not a standard data preprocessing activity.',
                'remember',
                ['Data transformation', 'Data cleaning', 'Data optimization', 'Data reduction']
            ),
            $make(
                'An input stream class in java that is used to read data from file is',
                'C',
                'FileInputStream is an input stream class used to read data from a file as a stream of bytes. FileOutputStream is for writing. RandomAccessFile supports both reading and writing, and PipedInputStream is for inter-thread communication.',
                'remember',
                ['FileOutputStream', 'PipedInputStream', 'FileInputStream', 'RandomAccessFile']
            ),
            $make(
                'A data link sub layer which is responsible for identifying Network layer protocols and then encapsulating them is known as:',
                'D',
                'The Logical Link Control (LLC) sublayer of the data link layer is responsible for identifying the Network layer protocol and encapsulating the data accordingly. The Media Access Control (MAC) sublayer handles physical addressing and access to the shared medium.',
                'remember',
                ['Point to point Encapsulation', 'Media Access Control', 'Frame relay', 'Logical Link control']
            ),
            $make(
                'Assume you have an interface called Payable as follows public interface Payable{ double getPaymentAmount(); } If you have another class Invoice that implements this interface and getQuantity() and getPricePerItem() methods that returns quantity and price per item, which of the following is the correct implementation?',
                'C',
                'A class implements an interface using the implements keyword, not extends (which is for class inheritance). The method must have the correct return type (double) and access modifier (public). Option (c) has the correct syntax: implements Payable, public double getPaymentAmount().',
                'apply',
                [
                    'public class Invoice extends Payable{ public double getPaymentAmount(){ return getQuantity() * getPricePerItem(); } }',
                    'public class Invoice implements Payable{ public getPaymentAmount(){ return getQuantity() * getPricePerItem(); } }',
                    'public class Invoice implements Payable{ public double getPaymentAmount(){ return getQuantity() * getPricePerItem(); } }',
                    'public abstract class Invoice implements Payable{ public double getPaymentAmount(){ return getQuantity() * getPricePerItem(); } }',
                ]
            ),
            $make(
                'Refer to the following schemas. Attributes underlined are primary keys HOTEL (Hotel_id: integer, Hotel_Name: string, Sub city: string) ROOM (Room_id: integer, Hotel_id: integer, Price: integer) BOOKING (Hotel_id: integer, Room_id: integer, Date_from: date, Date_to: date) GUEST (Guest_id: integer, Name: string, Country: string) Considering the above schema, which of the following SQL statement retrieves Hotel names with their respective Room_id',
                'A',
                'To retrieve hotel names with their room IDs, you need to join HOTEL and ROOM tables on the common attribute Hotel_id. Option (a) correctly specifies the join condition ROOM.Hotel_id = HOTEL.Hotel_id.',
                'apply',
                [
                    'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM WHERE ROOM.Hotel_id = HOTEL.Hotel_id',
                    'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM WHERE ROOM.Room_id = HOTEL.Hotel_id',
                    'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM WHERE ROOM.Room_id = HOTEL.Hotel_id and ROOM.Hotel_id = HOTEL.Hotel_id',
                    'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM',
                ]
            ),
            $make(
                'Which one is different from others?',
                'D',
                'Requirement elicitation, validation, and analysis are all core requirements engineering activities. Requirements status tracking is a management activity, not a core requirements engineering process.',
                'remember',
                ['Requirement elicitation', 'Requirements validation', 'Requirements analysis', 'Requirements status tracking']
            ),
            $make(
                'Which of the following keywords is used to define a variable in Javascript?',
                'D',
                'In JavaScript, variables can be defined using var, let, or const. "int" is used in languages like Java and C, and "val" is used in Scala and Kotlin. The question asks for "a" keyword (singular), and "let" is one such keyword. (Note: "const" is also correct, but "let" is the most common general-purpose variable declaration keyword.)',
                'remember',
                ['const', 'int', 'val', 'let']
            ),
            $make(
                'From the following, which one is not among the challenges that are faced by requirement engineers during requirement elicitation?',
                'B',
                'Obsolete requirements are a problem that arises later in the project lifecycle, not during the elicitation phase. During elicitation, challenges include conflicting requirements, changing requirements, and dealing with negative stakeholders.',
                'understand',
                ['Conflicting requirements', 'Obsolete requirement', 'requirement change', 'Negative stakeholders']
            ),
            $make(
                'When running your program, you did not see any error. However, the final output you got is not correct. What type of error is this?',
                'C',
                'A logical error occurs when a program compiles and runs without crashing, but produces incorrect output due to a flaw in the program\'s logic. Compiling and syntax errors prevent the program from running, and runtime errors cause crashes during execution.',
                'understand',
                ['Compiling error', 'Syntax error', 'Logical error', 'Run time error']
            ),
            $make(
                'Which of the following is against the professional ethics of software engineering?',
                'A',
                'According to the ACM/IEEE Software Engineering Code of Ethics, software engineers should not knowingly accept work that is outside their competence. Remaining up-to-date, respecting confidentiality, and using skills responsibly are all ethical behaviors.',
                'understand',
                [
                    'Accepting any works regardless of your competence',
                    'Responsibly remain up-to-date in your profession',
                    'Respect the confidentiality of your employers or clients',
                    'Use your technical skills responsibly',
                ]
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

        $this->command->info('Software Engineering Model Exit Exam seeded successfully with ' . count($questions) . ' questions.');
    }
}
