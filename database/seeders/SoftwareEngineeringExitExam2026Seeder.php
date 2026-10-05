<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwareEngineeringExitExam2026Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Software Engineering Exit Exam (2026)'],
            [
                'category_id' => 3, // Assuming category_id 3 is for comprehensive/exit exams
                'total_time' => 150,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'A process scheduling approach on which decision as to which available process will be executed by the Processor refers to:', 'options' => ['Long-term scheduling', 'I/O scheduling', 'Short-term scheduling', 'Medium-term scheduling'], 'answer' => 2],
            ['text' => 'Which of the following analysis mechanism defines the input for which the algorithm takes the least time (fastest time to complete)?', 'options' => ['Best case', 'Average case', 'Standard Case', 'Worst case'], 'answer' => 0],
            ['text' => 'Which of the following UML diagram is not used to represent dynamic behavior of an object during analysis?', 'options' => ['Instance diagram', 'Sequence diagram', 'Collaboration diagram', 'Activity diagram'], 'answer' => 0],
            ['text' => 'Assume there is Class A which is extended by Class B and Class C. Class A is declared as abstract, and also contains an abstract method called welcome; this method takes no parameters, and returns a String. Which of the following definitions of Class B will NOT cause a compiler error based on the above scenario?', 'options' => ['public class ClassB extends ClassA { public String whatObjectAmI() { return "I am a class B object"; } }', 'public class ClassB extends ClassA { public void welcome(String str) { } }', 'public class ClassB extends ClassA { public String whatObjectAmI() { return "I am a class B object"; } }', 'public class ClassB extends ClassA { public void welcome(String str) { } }'], 'answer' => 2],
            ['text' => 'Which of the following is not type of Ensemble learning?', 'options' => ['Lasso', 'Boosting', 'Bagging', 'Random forest'], 'answer' => 0],
            ['text' => 'A technique for generating plans with conditionals and loops are almost identical to those for generating programs from logical specifications is called', 'options' => ['Automatic programming', 'Automatic learning', 'Automatic monitoring', 'Automatic recursive'], 'answer' => 0],
            ['text' => 'The CSS property used to specify the transparency of an element is?', 'options' => ['Transparency', 'Opacity', 'Background', 'Alpha'], 'answer' => 1],
            ['text' => 'Which of the following describes the functionalities of application layer?', 'options' => ['It deals encapsulation of frames', 'It deals encapsulation of packets', 'It deals mechanical, electrical and physical connectivity', 'It is process to process interaction'], 'answer' => 3],
            ['text' => 'Which function is used to serialize an object into a JSON string in Javascript?', 'options' => ['parseJson()', 'toJson()', 'stringify()', 'parse()'], 'answer' => 2],
            ['text' => 'A TCP/IP port number used by SSH is?', 'options' => ['20', '22', '23', '21'], 'answer' => 1],
            ['text' => 'Given the following fragment of code, how many tests are required for 100% decision coverage?', 'options' => ['2', '6', '4', '3'], 'answer' => 2],
            ['text' => 'Which of the following is true regarding the referential triggered action ON UPDATE CASCADE', 'options' => ['sets the referencing primary key to NULL', 'change the value of the referencing foreign key attribute to the updated primary key value for all the referencing tuples', 'sets the referencing primary key of the base table to default value', 'deletes all tuples of the referencing table'], 'answer' => 1],
            ['text' => 'Which file system can be used to change certain kernel parameters at runtime using sysctl command?', 'options' => ['Ext4', 'Sysfs', 'Procs', 'None of the above'], 'answer' => 1],
            ['text' => 'A software tool, such as a design editor or a program debugger, that developers and other software stakeholders use to support an activity in the software development process is', 'options' => ['CASE tools', 'CMMI', 'CMM', 'BPMN'], 'answer' => 0],
            ['text' => 'Which of the following statements designates part of the process of how a switch resolves to forward a frame destined for a recognized unicast MAC address?', 'options' => ['It matches the unicast destination address to the bridging, or MAC address, table.', 'It matches the unicast source address to the bridging, or MAC address, table.', 'It matches the frame\'s incoming interface to the source MAC entry in the MAC address table.', 'It matches the destination IP address to the destination MAC address.'], 'answer' => 0],
            ['text' => 'Which of the following is a unique IPV4 address?', 'options' => ['172.17.17.17/26', '172.16.30.0/16', '172.16.25.250/16', '172.43.17.1/16'], 'answer' => 0],
            ['text' => 'Which one of the following is not correct?', 'options' => ['HTML form element can be of different types', 'HTML form elements are used for taking user input', 'HTML form elements are used for displaying outputs', 'HTML form elements are defined inside <form> tag'], 'answer' => 2],
            ['text' => 'One of the following statements addresses the characteristics of functional organization structure?', 'options' => ['Low to moderate project manager authority, low to moderate resource availability, and a full-time project manager\'s role', 'Little or no project manager authority, little or no resource availability, and the functional manager control the project budget', 'High to almost total project manager authority, high to almost total resource availability, and full-time project management administrative staff', 'None of the above'], 'answer' => 1],
            ['text' => 'What will be the output of the following program? int a = 4; System.out.print(++a * 5);', 'options' => ['5', '20', '24', '25'], 'answer' => 3],
            ['text' => 'In a quad-tree each non-leaf node has exactly ______ children.', 'options' => ['2', '1', '4', '3'], 'answer' => 2],
            ['text' => 'Which of the following mostly used by software project quality evaluators to using the approach of plan, check and act?', 'options' => ['IEEE', 'Capability maturity model', 'Six sigma', 'ISO model'], 'answer' => 2],
            ['text' => 'The result of the following program after running will be: int arr[] = {3, 4, 5, 6, 7}; for (int i = 0; i < arr.length - 2; ++i) System.out.println(arr[i] + " ");', 'options' => ['3 4 5', '3 4 5 6', '3 4', '3 4 5 6 7'], 'answer' => 0],
            ['text' => 'An Artificial Intelligence system is composed of:', 'options' => ['Agent and Environment', 'Data and Information', 'Device and Network', 'Technology and Evolution'], 'answer' => 0],
            ['text' => 'Which of the following is true regarding integration testing?', 'options' => ['It uses test data that simulates ideal scenarios.', 'It emphases on testing individual software components in isolation.', 'It proves the functioning of different software components when integrated together.', 'It is only performed after system testing is completed.'], 'answer' => 2],
            ['text' => 'Which of the following describes the leading agile development method?', 'options' => ['Sprint', 'Six sigma', 'Extreme programming', 'Scrum'], 'answer' => 3],
            ['text' => 'Which access modifier is suitable if you want your instance variables to be accessible from both the methods of the class and the descendant classes?', 'options' => ['public', 'private', 'protected', 'default'], 'answer' => 2],
            ['text' => 'Which of the following is not a data link layer technology?', 'options' => ['OSPF', 'VLAN', 'PPP', 'Frame-relay'], 'answer' => 0],
            ['text' => 'The purpose of <iostream> header file in C++ program is:', 'options' => ['Makes the code secure', 'to make the code readable', 'to provide input/output functionality', 'to create file streams'], 'answer' => 2],
            ['text' => 'What of the following describes informed search algorithms?', 'options' => ['They are optimal', 'They are admissible', 'They are consistent', 'They are complete'], 'answer' => 3],
            ['text' => 'Which one is not an architectural style?', 'options' => ['MVC', 'Client server', 'UML', 'OSI layer'], 'answer' => 2],
            ['text' => 'As a software tester, which testing principle can save time and cost of testing?', 'options' => ['Exhaustive testing is not possible', 'Testing early development process saves time and cost', 'Prioritize testing based on risk and criticality', 'All of the above'], 'answer' => 3],
            ['text' => 'Which of the following specifies divergence between Dijkstra\'s Algorithm (DA) and Uniform Cost Search (UCS) algorithms?', 'options' => ['DA is optimal, but not UCS', 'UCS finds the optimal solution while DA', 'DA first collects them into a Queue but UCS discover them as they come.', 'DA discovers nodes as they come while UCS first collects them in a Queue'], 'answer' => 1],
            ['text' => 'In software testing, a term which relates the genuine imperfect segments to the absolute number of segments anticipated as faulty known as:', 'options' => ['F-measure', 'Recall', 'Accuracy', 'Precision'], 'answer' => 0],
            ['text' => 'Which of the following is not true about binary tree?', 'options' => ['Empty tree is also a valid binary tree', 'We can visualize a binary tree as consisting of a root and two disjoint binary trees', 'A tree is called binary tree if each node has zero child, one child or two children', 'A tree is called binary tree if and only if each node has zero child'], 'answer' => 3],
            ['text' => 'What will happen if there is no break statement next to case labels in switch statement?', 'options' => ['All non-matching case labels will be executed', 'The program generates exception', 'The default block will be executed', 'The program will halt'], 'answer' => 0],
            ['text' => 'Security estimation is an essential component of ______ process.', 'options' => ['Software design', 'Software development', 'SRS design', 'Risk management'], 'answer' => 3],
            ['text' => 'Which of the following is one of the indirect applications of queues?', 'options' => ['Multiprogramming', 'Operating systems schedule jobs (with equal priority) in the order of arrival (e.g., a print queue).', 'Auxiliary data structure for algorithms', 'Simulation of real-world queues such as lines at a ticket counter'], 'answer' => 2],
            ['text' => 'Which development model helps to cope up with software requirement change to reduce the cost of rework?', 'options' => ['staged delivery', 'prototyping', 'Spiral model', 'Software Version control'], 'answer' => 2],
            ['text' => 'A temporary endeavor undertaken to create a unique product, service, or result is known as:', 'options' => ['Program', 'Portfolio', 'Project', 'Process'], 'answer' => 2],
            ['text' => 'Select the one different from others', 'options' => ['System design', 'Requirement validation', 'Requirement elicitation', 'Requirement analysis'], 'answer' => 0],
            ['text' => 'One of the following is model optimization technique', 'options' => ['Gradient descent', 'Bagging', 'Lasso', 'Gradient boosting'], 'answer' => 0],
            ['text' => 'The keyword used in the SELECT clause to eliminate duplicate tuples from the result of an SQL query is', 'options' => ['UNIQUE', 'DISTINCT', 'DELETE', 'REMOVE'], 'answer' => 1],
            ['text' => 'The ultimate purpose of inheritance in OOP is:', 'options' => ['Data protection', 'Code reusability', 'Resources saving', 'Providing multiple forms for methods'], 'answer' => 1],
            ['text' => 'The base class from which all classes in Java are inherited?', 'options' => ['java.lang.class', 'java.class.inherited', 'java.lang.Object', 'java.class.object'], 'answer' => 2],
            ['text' => 'Which one is not among the layouts available in android?', 'options' => ['Card Layout', 'Linear Layout', 'Relative Layout', 'Frame Layout'], 'answer' => 0],
            ['text' => 'Which CSS element is used to make rounded borders around elements?', 'options' => ['border-circle', 'border-rounded', 'border-radius', 'border-corner'], 'answer' => 2],
            ['text' => 'A technique that allows large numbers of ideas to be classified into groups for review and analysis', 'options' => ['Affinity Diagrams', 'Activity-on-Node', 'Activity List', 'Adaptive Life Cycle'], 'answer' => 0],
            ['text' => 'Which of the following refers to unauthorized disclosure of information?', 'options' => ['Integrity', 'Confidentiality', 'Authentication', 'Authorization'], 'answer' => 1],
            ['text' => 'Which of the following is not the contribution of the big data analysis', 'options' => ['To introduce new culture of data usage', 'To gain competitive advantage', 'To cope up with volatile market', 'To satisfy customer need'], 'answer' => 3],
            ['text' => 'The correct structure of the for loop statement is:', 'options' => ['for(initialization, condition, increment/decrement)', 'for(initialization; condition)', 'for(increment/decrement; initialization; condition)', 'for(initialization; condition; increment/decrement)'], 'answer' => 3],
            ['text' => 'Introducing new requirement at the later phase of the project is not recommended due to?', 'options' => ['Cost of change', 'coding complexity', 'analysis complexity', 'requirement complexity'], 'answer' => 0],
            ['text' => 'Being a software tester you want to verify the integration of the message between different processes communication using', 'options' => ['Network authorization', 'Decryption algorithm', 'Message Digest', 'Digital Signature'], 'answer' => 3],
            ['text' => 'Fundamental program structure consists of the following core components except', 'options' => ['back end component', 'front end component', 'input/output', 'control structures'], 'answer' => 0],
            ['text' => 'Assume you have the following hash table, implemented using linear probing. The hash function you are using is the identity function, f(x) = x. In which order could the elements have been added to the hash table?', 'options' => ['12, 14, 3, 9, 4, 18, 21', '9, 14, 4, 18, 12, 3, 21', '12, 9, 18, 3, 14, 21, 4', '12, 3, 14, 18, 4, 9, 21'], 'answer' => 3],
            ['text' => 'If your software system can continue in spite of unexpected problems from internal and external environment, we say your system has good:', 'options' => ['Integrity', 'Robustness', 'Maintainability', 'Reliability'], 'answer' => 1],
            ['text' => 'What does velocity in big data refer to?', 'options' => ['Speed of storage consumption', 'Speed of data ingestion', 'Speed of input data generation', 'Speed of data processing and storing'], 'answer' => 3],
            ['text' => 'Which of the following android component displays the part of an activity on screen?', 'options' => ['Manifest', 'Intent', 'View', 'Fragment'], 'answer' => 3],
            ['text' => 'Assume that you are assigned to design a dormitory management database. A dormitory is located on some building and has attributes specified as DORM (DormID, floornumber) and DormID is a primary key. Based on university\'s rule, six students can be assigned to one dorm. Students can be tracked with attributes STUDENT (IdNo, Name, Department) and IdNo is primary key. Referring to this scenario, if there is a rule that says every DORM must have at least one student, which of the following is true?', 'options' => ['STUDENT has a total participation', 'STUDENT has existence dependency', 'DORM has partial participation', 'DORM has existence dependency'], 'answer' => 0],
            ['text' => 'A program that initializes all aspects of the system, from CPU registers to device controllers and the contents of main memory, and then starts the operating system known as:', 'options' => ['Bootstrap', 'Cache memory', 'Bootloader', 'BIOS'], 'answer' => 2],
            ['text' => 'Method overriding is a characteristic of which OOP principle?', 'options' => ['Abstraction', 'Inheritance', 'Encapsulation', 'Polymorphism'], 'answer' => 3],
            ['text' => 'A tool that is used to check the quality of software to ensure that it meets some minimum coding standards.', 'options' => ['Code Auditor', 'Documenter', 'Test Data Generator', 'Interactive Debugger'], 'answer' => 0],
            ['text' => 'A system software that resides in main memory is', 'options' => ['Compiler', 'Loader', 'Executor', 'Linker'], 'answer' => 1],
            ['text' => 'Which object-oriented principle allows the creation of several methods with the same name that differ from each other by the type of input and output?', 'options' => ['Overriding', 'Inheritance', 'Encapsulation', 'Polymorphism'], 'answer' => 3],
            ['text' => 'Which one is not the criteria for selecting best programming language for your problem:', 'options' => ['Modularity', 'Platform dependency', 'Portability', 'Code efficiency'], 'answer' => 1],
            ['text' => 'Which of the following virtual machines is used by the Android operating system?', 'options' => ['CLR', 'Docker', 'Dalvik virtual machine', 'JVM'], 'answer' => 2],
            ['text' => 'Which of the following is the first callback method that is invoked by the system during an activity life-cycle?', 'options' => ['onRestart() method', 'onCreate() method', 'onClick() method', 'onStart() method'], 'answer' => 1],
            ['text' => 'APK stands for:', 'options' => ['Android Phone Kit', 'Android Package Kit', 'Android Page Kit', 'Android Platform Kit'], 'answer' => 1],
            ['text' => 'Which principle states that 80% of the problems can be fixed with 20% of the entire effort?', 'options' => ['Pairwise principle', 'Pareto principle', 'Pesticide principle', 'Defect clustering'], 'answer' => 1],
            ['text' => 'Select the one that is not correct related to generalization in system modeling.', 'options' => ['In generalization, the attributes and operations associated with higher-level classes are also associated with the lower-level classes', 'The higher-level classes are more specific than the lower-level classes by adding specific attributes and operations', 'facilitate easy modification of data', 'common information will be maintained in one place'], 'answer' => 1],
            ['text' => 'Action attribute in HTML forms specifies', 'options' => ['The auto completion of form', 'Which HTTP method is used', 'Which action is going on', 'Where to submit form'], 'answer' => 3],
            ['text' => 'Which of the following indicates the assurance that a product, service, or result meets the needs of the customer and other identified stakeholders?', 'options' => ['Variance', 'SWOT Analysis', 'Validation', 'Verification'], 'answer' => 2],
            ['text' => 'In a relation design, primary key is a critical constraint that should be considered. It should be defined:', 'options' => ['Non editable', 'NOT NULL', 'Within limited value', 'Unique'], 'answer' => 1],
            ['text' => 'Adding additional header information as data moved from the application layer to down refers to:', 'options' => ['De-capsulation', 'Routing', 'Encapsulation', 'Framing'], 'answer' => 2],
            ['text' => 'The incredible change in business and society as emerging economies develop and new technologies become available mainly:', 'options' => ['Makes obsolete the already existing software systems', 'Leads to demand for new software architecture', 'Requires new testing on the existing software systems', 'Leads to Privacy and security breaches'], 'answer' => 1],
            ['text' => 'A software work product which is associated with the test execution process group is known as:', 'options' => ['Test Reports', 'Requirements', 'Test Cases', 'Code'], 'answer' => 0],
            ['text' => 'One of the following statements is inappropriate about Artificial Intelligence?', 'options' => ['An agent perceives its environment through effectors.', 'It is a preprogrammed system.', 'AI is a multidisciplinary field of study.', 'Ability to learn from the environment'], 'answer' => 1],
            ['text' => 'Which of the following concept describes bootstrapping?', 'options' => ['A language interpret other language program', 'A language compile itself', 'A language compiling other language program', 'All of the above'], 'answer' => 1],
            ['text' => 'Identify the one that does not affect architectural decision', 'options' => ['Architectural style to be used', 'Type of the application to be developed', 'The way the data is stored', 'Expected performance of the system'], 'answer' => 2],
            ['text' => 'You fit a model too closely to the particularities of the training set and obtain a model that works well on the training set but works poorly on a new data. This scenario is known as:', 'options' => ['over fitting', 'sweet spot', 'under performing', 'under fitting'], 'answer' => 0],
            ['text' => 'For the software architecture to be easily understood by other design experts for later maintenance and scalability, there should be', 'options' => ['Architectural optimization techniques', 'Architectural notation and semantic description', 'Architectural refactoring', 'Architectural reverse engineering'], 'answer' => 1],
            ['text' => 'A modification of the free-list approach is to store the addresses of n free blocks in the first free block.', 'options' => ['Grouping', 'Counting', 'Linked-list', 'Deadlock'], 'answer' => 0],
            ['text' => 'If performance is the critical requirement of your architecture, which architectural approach you apply while architecting your system?', 'options' => ['Increase number of component communication', 'Increase number of components', 'Localize critical operations', 'Distribute operations across network'], 'answer' => 2],
            ['text' => 'What is the time complexity of the following function? for(int i=0; i<n; i++) for(int j=i; j<i*i; j++) if(j%i==0) for(int k=0; k<j; k++) print("*");', 'options' => ['O(n⁷)', 'O(n²)', 'O(n⁵)', 'O(nlogn)'], 'answer' => 2],
            ['text' => 'Database approach supports different user groups who might have different interest in different parts of the database. This characteristic of data base describes:', 'options' => ['Parallel transaction', 'Multiple users', 'Multiple views', 'Concurrent transaction'], 'answer' => 2],
            ['text' => 'To reduce the dispute that might arise between the customer and contractor, each requirement should be documented and later checked during product delivery whether each documented requirements are fully implemented or not. What type of requirement validation is this?', 'options' => ['Realism check', 'Verifiability', 'Completeness check', 'Validity check'], 'answer' => 1],
            ['text' => 'Select the correct statement that describes local search algorithms (LSA):', 'options' => ['The quality of the solution found by LSA depends heavily on the starting point and the choice of the neighborhood function', 'LSA are typically used for solving convex optimization problems.', 'The time complexity of LSA is independent of the size of the problem.', 'LSA always guarantee to find the globally optimal solution.'], 'answer' => 0],
            ['text' => 'One of the following is not purpose of software testing?', 'options' => ['Improving product acceptance', 'Finding defects', 'Evaluating quality', 'Preventing defects'], 'answer' => 0],
            ['text' => 'Which of the following statements is false when a packet is being compared to an access list?', 'options' => ['It\'s always compared with each line of the access list in sequential order.', 'Until all lines have been analyzed, the comparison is not over.', 'There is an implicit "deny" at the end of each access list', 'Once the packet matches the condition on a line of the access list, the packet is'], 'answer' => 1],
            ['text' => 'You have received an e-mail which is unsolicited and commercially known as?', 'options' => ['Wana Cry', 'Spam', 'Trash', 'Adware'], 'answer' => 1],
            ['text' => 'For which of the following Android is mainly developed?', 'options' => ['Servers', 'Mobile devices', 'Laptops', 'Desktops'], 'answer' => 1],
            ['text' => 'Which activity is not related to data preprocessing?', 'options' => ['Data transformation', 'Data cleaning', 'Data optimization', 'Data reduction'], 'answer' => 2],
            ['text' => 'An input stream class in java that is used to read data from file is', 'options' => ['FileOutputStream', 'PipedInputStream', 'FileInputStream', 'RandomAccessFile'], 'answer' => 2],
            ['text' => 'A data link sub layer which is responsible for identifying Network layer protocols and then encapsulating them is known as:', 'options' => ['Point to point Encapsulation', 'Media Access Control', 'Frame relay', 'Logical Link control'], 'answer' => 3],
            ['text' => 'Assume you have an interface called Payable as follows: public interface Payable { double getPaymentAmount(); } If you have another class Invoice that implements this interface and getQuantity() and getPricePerItem() methods that returns quantity and price per item, which of the following is the correct implementation?', 'options' => ['public class Invoice extends Payable { ... }', 'public class Invoice implements Payable { public getPaymentAmount() { ... } }', 'public class Invoice implements Payable { public double getPaymentAmount() { return getQuantity() * getPricePerItem(); } }', 'public abstract class Invoice implements Payable { ... }'], 'answer' => 2],
            ['text' => 'Considering the provided schema, which of the following SQL statement retrieves Hotel names with their respective Room_id?', 'options' => ['SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM WHERE ROOM.Hotel_id = HOTEL.Hotel_id', 'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM WHERE ROOM.Room_id = HOTEL.Hotel_id', 'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM WHERE ROOM.Room_id = HOTEL.Hotel_id and ROOM.Hotel_id = HOTEL.Hotel_id', 'SELECT Hotel_Name, Room_Id FROM HOTEL, ROOM'], 'answer' => 0],
            ['text' => 'Which one is different from others?', 'options' => ['Requirement elicitation', 'Requirements validation', 'Requirements analysis', 'Requirements status tracking'], 'answer' => 3],
            ['text' => 'Which of the following keywords is used to define a variable in Javascript?', 'options' => ['const', 'int', 'val', 'let'], 'answer' => 3],
            ['text' => 'From the following, which one is not among the challenges that are faced by requirement engineers during requirement elicitation?', 'options' => ['Conflicting requirements', 'Obsolete requirement', 'requirement change', 'Negative stakeholders'], 'answer' => 2],
            ['text' => 'When running your program, you did not see any error. However, the final output you got is not correct. What type of error is this?', 'options' => ['Compiling error', 'Syntax error', 'Logical error', 'Run time error'], 'answer' => 2],
            ['text' => 'Which of the following is against the professional ethics of software engineering?', 'options' => ['Accepting any works regardless of your competence', 'Responsibly remain up-to-date in your profession', 'Respect the confidentiality of your employers or clients', 'Use your technical skills responsibly'], 'answer' => 0],
        ];

        // questions.topic_id is a required FK.
        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting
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
